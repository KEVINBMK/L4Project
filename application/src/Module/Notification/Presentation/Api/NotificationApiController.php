<?php

declare(strict_types=1);

namespace App\Module\Notification\Presentation\Api;

use App\Module\Notification\Application\Service\NotificationService;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Infrastructure\Security\NotificationVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/notifications')]
final class NotificationApiController extends AbstractController
{
    public function __construct(
        private readonly NotificationRepository $notifications,
        private readonly NotificationService $notificationService,
    ) {
    }

    #[Route('', name: 'api_v1_notifications_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $filter = $request->query->getString('filtre', 'all');
        $page = max(1, $request->query->getInt('page', 1));
        $result = $this->notifications->findPaginatedForUser($user, $filter, $page, 20);

        return new JsonResponse([
            'data' => array_map($this->serialize(...), $result['items']),
            'meta' => [
                'apiVersion' => 'v1',
                'page' => $result['page'],
                'pages' => $result['pages'],
                'total' => $result['total'],
                'filtre' => $filter,
            ],
        ]);
    }

    #[Route('/non-lues/count', name: 'api_v1_notifications_unread_count', methods: ['GET'])]
    public function unreadCount(): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }

        return new JsonResponse([
            'data' => ['count' => $this->notifications->countUnreadForUser($user)],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/{publicId}/lire', name: 'api_v1_notifications_read', methods: ['POST'])]
    public function read(string $publicId): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $notification = $this->notifications->findOneForUserByPublicId($user, $publicId);
        if ($notification === null) {
            return new JsonResponse(['error' => ['code' => 'NOT_FOUND', 'message' => 'Notification introuvable.']], 404);
        }
        if (!$this->isGranted(NotificationVoter::MARK_READ, $notification)) {
            return new JsonResponse(['error' => ['code' => 'FORBIDDEN', 'message' => 'Accès refusé.']], 403);
        }
        $this->notificationService->markAsRead($notification);

        return new JsonResponse(['data' => $this->serialize($notification), 'meta' => ['apiVersion' => 'v1']]);
    }

    #[Route('/tout-lire', name: 'api_v1_notifications_read_all', methods: ['POST'])]
    public function readAll(): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $updated = $this->notificationService->markAllAsRead($user);

        return new JsonResponse([
            'data' => ['updated' => $updated],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    private function requireUser(): User|JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User || $user->getId() === null) {
            return new JsonResponse(['error' => ['code' => 'AUTHENTICATION_REQUIRED', 'message' => 'Authentification requise.']], 401);
        }

        return $user;
    }

    /** @return array<string, mixed> */
    private function serialize(\App\Module\Notification\Domain\Entity\Notification $notification): array
    {
        return [
            'publicId' => $notification->getPublicId(),
            'type' => $notification->getType()->value,
            'typeLabel' => $notification->getType()->label(),
            'titre' => $notification->getTitre(),
            'message' => $notification->getMessage(),
            'lue' => $notification->estLue(),
            'lueLe' => $notification->getLueLe()?->format(DATE_ATOM),
            'createdAt' => $notification->getCreatedAt()->format(DATE_ATOM),
            'lien' => $notification->obtenirLienInterne(),
            'documentPublicId' => $notification->getDocument()?->getPublicId(),
            'tachePublicId' => $notification->getTache()?->getPublicId(),
        ];
    }
}
