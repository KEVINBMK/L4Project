<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Api;

use App\Module\Administration\Application\Dto\ReportCriteria;
use App\Module\Administration\Application\Service\AdministrativeIndicatorService;
use App\Module\Administration\Application\Service\ReportBuilderService;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
final class ReportApiController extends AbstractController
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly DocumentVisibilityService $visibility,
        private readonly ReportBuilderService $reportBuilder,
        private readonly AdministrativeIndicatorService $indicators,
    ) {
    }

    #[Route('/rapports/synthese', name: 'api_v1_rapports_synthese', methods: ['GET'])]
    public function synthese(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $criteria = ReportCriteria::fromRequest($request);
        $report = $this->reportBuilder->build($user, $criteria);

        return new JsonResponse([
            'data' => [
                'title' => $report['title'],
                'role' => $report['role_key'],
                'scope' => $report['scope_label'],
                'periode' => ['du' => $criteria->du->format('Y-m-d'), 'au' => $criteria->au->format('Y-m-d')],
                'indicators' => $report['indicators'],
                'documentsCount' => count($report['document_rows']),
                'tasksCount' => count($report['task_rows']),
            ],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/rapports/documents', name: 'api_v1_rapports_documents', methods: ['GET'])]
    public function documents(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $report = $this->reportBuilder->build($user, ReportCriteria::fromRequest($request));

        return new JsonResponse([
            'data' => [
                'headers' => $report['document_headers'],
                'rows' => $report['document_rows'],
            ],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/rapports/taches', name: 'api_v1_rapports_taches', methods: ['GET'])]
    public function tasks(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $report = $this->reportBuilder->build($user, ReportCriteria::fromRequest($request));

        return new JsonResponse([
            'data' => [
                'headers' => $report['task_headers'],
                'rows' => $report['task_rows'],
            ],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/rapports/validations', name: 'api_v1_rapports_validations', methods: ['GET'])]
    public function validations(Request $request): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }
        $indicators = $this->indicators->indicatorsFor($user);

        return new JsonResponse([
            'data' => $indicators['validations'] ?? [],
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/indicateurs/dashboard', name: 'api_v1_indicateurs_dashboard', methods: ['GET'])]
    public function indicateurs(): JsonResponse
    {
        $user = $this->requireUser();
        if ($user instanceof JsonResponse) {
            return $user;
        }

        return new JsonResponse([
            'data' => $this->indicators->indicatorsFor($user),
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    private function requireUser(): User|JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => ['code' => 'AUTHENTICATION_REQUIRED', 'message' => 'Authentification requise.']], 401);
        }
        if ($this->visibility->primaryDashboardRole($user) === 'administrateur') {
            return $user;
        }
        try {
            $this->rolePolicy->assertCanAccessBusiness($user);
        } catch (BusinessRuleViolation) {
            return new JsonResponse(['error' => ['code' => 'FORBIDDEN', 'message' => 'Accès refusé.']], 403);
        }

        return $user;
    }
}
