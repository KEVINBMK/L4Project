<?php

declare(strict_types=1);

namespace App\Module\Notification\Presentation\Web;

use App\Module\Notification\Application\Service\NotificationService;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Infrastructure\Security\NotificationVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/notifications')]
final class NotificationController extends AbstractController
{
    public function __construct(
        private readonly NotificationRepository $notifications,
        private readonly NotificationService $notificationService,
    ) {
    }

    #[Route('', name: 'app_notifications_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $user = $this->requireUser();
        $filter = $this->normalizeFilter($request->query->getString('filtre', 'all'));
        $page = max(1, $request->query->getInt('page', 1));

        $pagination = $this->notifications->findPaginatedForUser($user, $filter, $page, 10);
        $unreadCount = $this->notifications->countUnreadForUser($user);

        return $this->render('notification/index.html.twig', [
            'notifications' => $pagination['items'],
            'pagination' => $pagination,
            'filter' => $filter,
            'unreadCount' => $unreadCount,
        ]);
    }

    #[Route('/{publicId}/lire', name: 'app_notifications_read', methods: ['POST'])]
    public function read(string $publicId, Request $request): RedirectResponse
    {
        $user = $this->requireUser();
        $notification = $this->notifications->findOneForUserByPublicId($user, $publicId);
        if ($notification === null) {
            throw $this->createNotFoundException('Notification introuvable.');
        }

        $this->denyAccessUnlessGranted(NotificationVoter::MARK_READ, $notification);

        if (!$this->isCsrfTokenValid('read_notification_'.$publicId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $this->notificationService->markAsRead($notification);
        $this->addFlash('success', 'Notification marquée comme lue.');

        return $this->redirectToRoute('app_notifications_index', $this->preserveListQuery($request));
    }

    #[Route('/tout-lire', name: 'app_notifications_read_all', methods: ['POST'])]
    public function readAll(Request $request): RedirectResponse
    {
        $user = $this->requireUser();

        if (!$this->isCsrfTokenValid('read_all_notifications', $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $updated = $this->notificationService->markAllAsRead($user);
        $this->addFlash(
            'success',
            $updated > 0
                ? sprintf('%d notification(s) marquée(s) comme lue(s).', $updated)
                : 'Aucune notification non lue à traiter.',
        );

        return $this->redirectToRoute('app_notifications_index', $this->preserveListQuery($request));
    }

    private function requireUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User || $user->getId() === null) {
            throw $this->createAccessDeniedException();
        }

        return $user;
    }

    private function normalizeFilter(string $filter): string
    {
        return match ($filter) {
            'unread', 'non_lues', 'non-lues' => 'unread',
            'read', 'lues' => 'read',
            default => 'all',
        };
    }

    /** @return array{filtre?: string, page?: int} */
    private function preserveListQuery(Request $request): array
    {
        $query = [];
        $filter = $this->normalizeFilter($request->query->getString('filtre', 'all'));
        if ($filter !== 'all') {
            $query['filtre'] = $filter;
        }
        $page = $request->query->getInt('page', 1);
        if ($page > 1) {
            $query['page'] = $page;
        }

        return $query;
    }
}
