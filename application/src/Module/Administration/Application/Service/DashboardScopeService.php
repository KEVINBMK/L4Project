<?php

declare(strict_types=1);

namespace App\Module\Administration\Application\Service;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Tache\Application\Dto\TaskSearchCriteria;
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
        private readonly AdministrativeIndicatorService $indicators,
        private readonly NotificationRepository $notifications,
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
            'pending_transmission' => $this->documents->searchVisible($user, null, DocumentStatus::ENREGISTRE->value, null, 5),
            'latest_documents' => $this->documents->latestForUser($user, 5),
            'unread_notifications' => $this->unread($user),
            'indicators' => $this->indicators->indicatorsFor($user),
        ];
    }

    /** @return array<string, mixed> */
    private function agentDashboard(User $user): array
    {
        $now = new DateTimeImmutable();

        return [
            'role_key' => 'agent',
            'partial' => 'dashboard/_agent.html.twig',
            'tasks' => $this->tasks->searchAdvanced($user, new TaskSearchCriteria(perPage: 5))['items'],
            'overdue_tasks' => $this->tasks->findOverdueForUser($user, $now, 5),
            'tasks_to_start' => $this->tasks->searchAdvanced($user, new TaskSearchCriteria(statut: TaskStatus::AFFECTEE->value, perPage: 5))['items'],
            'returned_tasks' => $this->tasks->searchAdvanced($user, new TaskSearchCriteria(quickFilter: 'retournee', perPage: 5))['items'],
            'latest_documents' => $this->documents->latestForUser($user, 5),
            'primary_task' => ($this->tasks->findOverdueForUser($user, $now, 1)[0] ?? null)
                ?? ($this->tasks->searchAdvanced($user, new TaskSearchCriteria(statut: TaskStatus::AFFECTEE->value, perPage: 1))['items'][0] ?? null)
                ?? ($this->tasks->searchAdvanced($user, new TaskSearchCriteria(perPage: 1))['items'][0] ?? null),
            'counts' => $this->documents->countsForUser($user),
            'indicators' => $this->indicators->indicatorsFor($user),
            'unread_notifications' => $this->unread($user),
        ];
    }

    /** @return array<string, mixed> */
    private function chefBureauDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);

        return [
            'role_key' => 'chef_bureau',
            'partial' => 'dashboard/_chef_bureau.html.twig',
            'counts' => $counts,
            'documents_total' => array_sum($counts),
            'bureau_documents' => $this->documents->latestForUser($user, 5),
            'unassigned_hint' => $this->documents->countByStatusForUser($user, DocumentStatus::MIS_EN_ACTION),
            'validation_level1' => ($counts[DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'returned' => $counts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
            'blocked' => $counts[DocumentStatus::BLOQUE->value] ?? 0,
            'tasks_in_progress' => $this->tasks->searchAdvanced($user, new TaskSearchCriteria(quickFilter: 'en_cours', perPage: 5))['items'],
            'overdue_tasks' => $this->tasks->findOverdueForUser($user, new DateTimeImmutable(), 5),
            'latest_documents' => $this->documents->latestForUser($user, 5),
            'indicators' => $this->indicators->indicatorsFor($user),
            'unread_notifications' => $this->unread($user),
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
            'blocked' => $this->documents->searchVisible($user, null, DocumentStatus::BLOQUE->value, null, 5),
            'validation_level2' => ($counts[DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'returned' => $counts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
            'by_bureau' => array_slice($this->documentsByBureau($user), 0, 5),
            'latest_documents' => $this->documents->latestForUser($user, 5),
            'overdue_tasks' => $this->tasks->findOverdueForUser($user, new DateTimeImmutable(), 5),
            'indicators' => $this->indicators->indicatorsFor($user),
            'unread_notifications' => $this->unread($user),
        ];
    }

    /** @return array<string, mixed> */
    private function directriceDashboard(User $user): array
    {
        $counts = $this->documents->countsForUser($user);
        $ind = $this->indicators->indicatorsFor($user);

        return [
            'role_key' => 'directrice',
            'partial' => 'dashboard/_directrice.html.twig',
            'counts' => $counts,
            'final_validations' => ($counts[DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value] ?? 0)
                + ($counts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
            'blocked' => $this->documents->searchVisible($user, null, DocumentStatus::BLOQUE->value, null, 5),
            'rejected' => $counts[DocumentStatus::REJETE->value] ?? 0,
            'closed' => $counts[DocumentStatus::CLOTURE->value] ?? 0,
            'total' => array_sum($counts),
            'latest_documents' => $this->documents->latestForUser($user, 5),
            'by_bureau' => array_slice($this->documentsByBureau($user), 0, 5),
            'overdue_count' => count($this->tasks->findOverdueForUser($user, new DateTimeImmutable(), 100)),
            'indicators' => $ind,
            'global_delay' => $ind['delais_heures']['global_validation'] ?? null,
            'unread_notifications' => $this->unread($user),
        ];
    }

    /** @return array<string, mixed> */
    private function adminDashboard(User $user): array
    {
        $tech = $this->indicators->indicatorsFor($user);

        return [
            'role_key' => 'administrateur',
            'partial' => 'dashboard/_administrateur.html.twig',
            'users_active' => $tech['technique']['utilisateurs_actifs'] ?? 0,
            'users_inactive' => $tech['technique']['utilisateurs_desactives'] ?? 0,
            'bureaux_count' => $tech['technique']['bureaux_actifs'] ?? 0,
            'types_count' => $tech['technique']['types_documents_actifs'] ?? 0,
            'latest_logins' => array_slice(array_values(array_filter(
                $this->users->findBy([], ['nom' => 'ASC']),
                static fn (User $u): bool => $u->getDerniereConnexion() !== null,
            )), 0, 8),
            'viewer' => $user,
            'indicators' => $tech,
        ];
    }

    /** @return list<array{bureau: string, total: int}> */
    private function documentsByBureau(User $user): array
    {
        return $this->documents->countByBureauForUser($user);
    }

    private function unread(User $user): int
    {
        return $user->getId() ? $this->notifications->countUnreadForUser($user) : 0;
    }
}
