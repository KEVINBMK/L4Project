<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Presentation\Web;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HistoryController extends AbstractController
{
    #[Route('/historique', name: 'app_history_index', methods: ['GET'])]
    public function __invoke(
        HistoriqueActionRepository $history,
        RolePolicy $rolePolicy,
        DocumentVisibilityService $visibility,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        try {
            $rolePolicy->assertCanAccessBusiness($user);
        } catch (BusinessRuleViolation $exception) {
            throw $this->createAccessDeniedException($exception->getMessage());
        }

        $events = $history->findBy([], ['createdAt' => 'DESC'], 200);
        $events = array_values(array_filter(
            $events,
            static fn ($event): bool => $event->getDocument() !== null
                && $visibility->canViewDocument($user, $event->getDocument()),
        ));
        $events = array_slice($events, 0, 100);

        return $this->render('history/index.html.twig', [
            'history' => $events,
            'can_view_confidential' => !($user->hasRoleCode('ROLE_SECRETARIAT') || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION') || $user->hasRoleCode('ROLE_AUDITEUR')),
        ]);
    }
}
