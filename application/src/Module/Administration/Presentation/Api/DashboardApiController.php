<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Api;

use App\Module\Administration\Application\Service\DashboardScopeService;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
final class DashboardApiController extends AbstractController
{
    #[Route('/dashboard', name: 'api_v1_dashboard', methods: ['GET'])]
    public function __invoke(
        DashboardScopeService $dashboardScope,
        DocumentVisibilityService $visibility,
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return new JsonResponse([
                'error' => ['code' => 'AUTHENTICATION_REQUIRED', 'message' => 'Authentification requise.'],
            ], 401);
        }

        $dashboard = $dashboardScope->dashboardFor($user);
        unset($dashboard['partial'], $dashboard['latest_documents'], $dashboard['received_today'], $dashboard['pending_transmission'], $dashboard['bureau_documents'], $dashboard['blocked'], $dashboard['tasks'], $dashboard['overdue_tasks'], $dashboard['tasks_to_start'], $dashboard['returned_tasks'], $dashboard['tasks_in_progress'], $dashboard['latest_logins'], $dashboard['viewer']);

        if ($visibility->primaryDashboardRole($user) === 'administrateur') {
            return new JsonResponse([
                'data' => [
                    'role' => 'administrateur',
                    'users_active' => $dashboard['users_active'] ?? 0,
                    'users_inactive' => $dashboard['users_inactive'] ?? 0,
                    'bureaux_count' => $dashboard['bureaux_count'] ?? 0,
                    'documents' => null,
                ],
                'meta' => ['apiVersion' => 'v1'],
            ]);
        }

        return new JsonResponse([
            'data' => [
                'role' => $dashboard['role_key'] ?? null,
                'counts' => $dashboard['counts'] ?? [],
                'documents_total' => $dashboard['documents_total'] ?? $dashboard['total'] ?? array_sum($dashboard['counts'] ?? []),
            ],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }
}
