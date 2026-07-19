<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Web;

use App\Module\Administration\Application\Service\DashboardScopeService;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/tableau-de-bord', name: 'app_dashboard', methods: ['GET'])]
    public function __invoke(
        DashboardScopeService $dashboardScope,
        DocumentVisibilityService $visibility,
        NotificationRepository $notifications,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ($visibility->isTechnicalAdminOnly($user)) {
            return $this->redirectToRoute('app_admin_index');
        }

        $dashboard = $dashboardScope->dashboardFor($user);
        $dashboard['unread_notifications'] = $user->getId()
            ? $notifications->countUnread((int) $user->getId())
            : 0;

        return $this->render('dashboard/index.html.twig', $dashboard);
    }
}
