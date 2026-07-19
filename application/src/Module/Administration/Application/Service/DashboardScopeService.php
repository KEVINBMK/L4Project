<?php

declare(strict_types=1);

namespace App\Module\Administration\Application\Service;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;

final class DashboardScopeService
{
    public function __construct(
        private readonly DocumentVisibilityService $visibility,
        private readonly DocumentRepository $documents,
        private readonly TacheRepository $tasks,
        private readonly UserRepository $users,
        private readonly BureauRepository $bureaux,
    ) {
    }

    /** @return array<string, mixed> */
    public function dashboardFor(User $user): array
    {
        $role = $this->visibility->primaryDashboardRole($user);

        return match ($role) {
            'administrateur' => $this->adminDashboard($user),
            'secretariat' => $this->secretariatDashboard($user),
            'chef_bureau' => $this->chefBureauDashboard($user),
            'chef_division' => $this->chefDivisionDashboard($user),
            'directrice' => $this->directriceDashboard($user),
            default => $this->agentDashboard($user),
        };
    }

    /** @return array<string, mixed> */
    private function secretariatDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);

        return [
            'role_key' => 'secretariat',
            'partial' => 'dashboard/_secretariat.html.twig',
            'counts' => $counts,
            'received_today' => $this->documents->receivedTodayForUser($user),
            'to_register' => $this->documents->countByStatusForUser($user, DocumentStatus::RECU),
            'to_transmit' => ($counts[DocumentStatus::ENREGISTRE->value] ?? 0) + ($counts[DocumentStatus::MIS_EN_ACTION->value] ?? 0),
            'pending_transmission' => $this->documents->searchVisible($user, null, DocumentStatus::ENREGISTRE->value, null, 10),
            'latest_documents' => $this->documents->latestForUser($user, 8),
        ];
    }

    /** @return array<string, mixed> */
    private function agentDashboard(User $user): array
    {
        $tasks = $user->getId() ? $this->tasks->findVisibleForUser($user) : [];
        $now = new DateTimeImmutable();
        $overdue = array_values(array_filter(
            $tasks,
            static fn ($task): bool => $task->getEcheance() !== null
                && $task->getEcheance() < $now
                && \in_array($task->getStatut(), [
                    TaskStatus::AFFECTEE,
                    TaskStatus::EN_COURS,
                    TaskStatus::EN_ATTENTE_VALIDATION,
                    TaskStatus::EN_VALIDATION_BUREAU,
                    TaskStatus::EN_VALIDATION_DIVISION,
                    TaskStatus::EN_DECISION_DIRECTION,
                ], true),
        ));
        $toStart = array_values(array_filter($tasks, static fn ($task): bool => $task->getStatut() === TaskStatus::AFFECTEE));
        $returned = array_values(array_filter($tasks, static fn ($task): bool => $task->getStatut() === TaskStatus::RETOURNEE_CORRECTION));

        return [
            'role_key' => 'agent',
            'partial' => 'dashboard/_agent.html.twig',
            'tasks' => array_slice($tasks, 0, 10),
            'overdue_tasks' => $overdue,
            'tasks_to_start' => $toStart,
            'returned_tasks' => $returned,
            'latest_documents' => $this->documents->latestForUser($user, 8),
            'counts' => $this->documents->countsForUser($user),
        ];
    }

    /** @return array<string, mixed> */
    private function chefBureauDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);
        $tasks = $this->tasks->findVisibleForUser($user);

        return [
            'role_key' => 'chef_bureau',
            'partial' => 'dashboard/_chef_bureau.html.twig',
            'counts' => $counts,
            'documents_total' => array_sum($counts),
            'bureau_documents' => $this->documents->latestForUser($user, 10),
            'unassigned_hint' => $this->documents->countByStatusForUser($user, DocumentStatus::MIS_EN_ACTION),
            'validation_level1' => ($counts[DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'returned' => $counts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
            'blocked' => $counts[DocumentStatus::BLOQUE->value] ?? 0,
            'tasks_in_progress' => array_values(array_filter($tasks, static fn ($task): bool => $task->getStatut() === TaskStatus::EN_COURS)),
            'latest_documents' => $this->documents->latestForUser($user, 8),
        ];
    }

    /** @return array<string, mixed> */
    private function chefDivisionDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);

        return [
            'role_key' => 'chef_division',
            'partial' => 'dashboard/_chef_division.html.twig',
            'counts' => $counts,
            'documents_total' => array_sum($counts),
            'blocked' => $this->documents->searchVisible($user, null, DocumentStatus::BLOQUE->value, null, 10),
            'validation_level2' => ($counts[DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'returned' => $counts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
            'by_bureau' => $this->documentsByBureau($user),
            'latest_documents' => $this->documents->latestForUser($user, 8),
        ];
    }

    /** @return array<string, mixed> */
    private function directriceDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);

        return [
            'role_key' => 'directrice',
            'partial' => 'dashboard/_directrice.html.twig',
            'counts' => $counts,
            'final_validations' => ($counts[DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'blocked' => $this->documents->searchVisible($user, null, DocumentStatus::BLOQUE->value, null, 10),
            'rejected' => $counts[DocumentStatus::REJETE->value] ?? 0,
            'closed' => $counts[DocumentStatus::CLOTURE->value] ?? 0,
            'total' => array_sum($counts),
            'latest_documents' => $this->documents->latestForUser($user, 8),
            'by_bureau' => $this->documentsByBureau($user),
        ];
    }

    /** @return array<string, mixed> */
    private function adminDashboard(User $user): array
    {
        $allUsers = $this->users->findBy([], ['nom' => 'ASC']);
        $active = count(array_filter($allUsers, static fn (User $u): bool => $u->isActif()));
        $inactive = count($allUsers) - $active;

        return [
            'role_key' => 'administrateur',
            'partial' => 'dashboard/_administrateur.html.twig',
            'users_active' => $active,
            'users_inactive' => $inactive,
            'bureaux_count' => count($this->bureaux->findBy(['actif' => true])),
            'latest_logins' => array_slice(array_values(array_filter(
                $allUsers,
                static fn (User $u): bool => $u->getDerniereConnexion() !== null,
            )), 0, 8),
            'viewer' => $user,
        ];
    }

    /** @return list<array{bureau: string, total: int}> */
    private function documentsByBureau(User $user): array
    {
        $docs = $this->documents->latestForUser($user, 200);
        $map = [];
        foreach ($docs as $document) {
            $name = $document->getBureauCourant()?->getNom() ?? '—';
            $map[$name] = ($map[$name] ?? 0) + 1;
        }
        $rows = [];
        foreach ($map as $bureau => $total) {
            $rows[] = ['bureau' => $bureau, 'total' => $total];
        }

        return $rows;
    }
}
