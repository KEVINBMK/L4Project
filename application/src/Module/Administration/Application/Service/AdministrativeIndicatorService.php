<?php

declare(strict_types=1);

namespace App\Module\Administration\Application\Service;

use App\Module\Document\Domain\Entity\TypeDocument;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Indicateurs administratifs centralisés (ne remplace pas DashboardScopeService).
 *
 * Délais : moyenne en heures entre paires d’événements HistoriqueAction
 * (RECEPTION → MISE_EN_ACTION, MISE_EN_ACTION → TRAITEMENT, VALIDATION niveaux via
 * TRANSMISSION/VALIDATION). Retourne null si aucun couple disponible.
 */
final class AdministrativeIndicatorService
{
    public function __construct(
        private readonly DocumentVisibilityService $visibility,
        private readonly DocumentRepository $documents,
        private readonly TacheRepository $tasks,
        private readonly HistoriqueActionRepository $history,
        private readonly UserRepository $users,
        private readonly BureauRepository $bureaux,
        private readonly EntityManagerInterface $em,
    ) {
    }

    /** @return array<string, mixed> */
    public function indicatorsFor(User $user, ?DateTimeImmutable $from = null, ?DateTimeImmutable $to = null): array
    {
        $role = $this->visibility->primaryDashboardRole($user);
        if ($role === 'administrateur') {
            return $this->technicalIndicators();
        }

        $docCounts = $this->documents->countsForUser($user);
        $taskRows = $this->tasks->countByStatusForUser($user);
        $taskCounts = [];
        foreach ($taskRows as $row) {
            $taskCounts[$row['statut']] = $row['total'];
        }
        $now = new DateTimeImmutable();
        $overdue = $this->tasks->countOverdueForUser($user, $now);
        $urgent = (int) $this->tasks->visibleQueryBuilder($user)
            ->select('COUNT(DISTINCT t.id)')
            ->andWhere('t.priorite = :urgence')
            ->setParameter('urgence', Priority::URGENTE)
            ->getQuery()->getSingleScalarResult();

        $delays = [
            'enregistrement_mise_en_action' => $this->history->averageDelayHours($user, EventType::RECEPTION, EventType::MISE_EN_ACTION, $from, $to),
            'traitement' => $this->history->averageDelayHours($user, EventType::MISE_EN_ACTION, EventType::TRAITEMENT, $from, $to),
            'validation_bureau' => $this->history->averageDelayHours($user, EventType::TRANSMISSION, EventType::VALIDATION, $from, $to),
            'validation_division' => null,
            'decision_direction' => null,
            'global_validation' => $this->history->averageDelayHours($user, EventType::RECEPTION, EventType::VALIDATION, $from, $to),
        ];

        return [
            'role' => $role,
            'documents' => [
                'total' => array_sum($docCounts),
                'enregistres' => $docCounts[DocumentStatus::ENREGISTRE->value] ?? 0,
                'en_traitement' => ($docCounts[DocumentStatus::EN_TRAITEMENT->value] ?? 0) + ($docCounts[DocumentStatus::AFFECTE->value] ?? 0),
                'validation_bureau' => ($docCounts[DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value] ?? 0) + ($docCounts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
                'validation_division' => $docCounts[DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value] ?? 0,
                'decision_direction' => $docCounts[DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value] ?? 0,
                'retournes' => $docCounts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
                'rejetes' => $docCounts[DocumentStatus::REJETE->value] ?? 0,
                'bloques' => $docCounts[DocumentStatus::BLOQUE->value] ?? 0,
                'valides' => $docCounts[DocumentStatus::VALIDE->value] ?? 0,
                'clotures' => $docCounts[DocumentStatus::CLOTURE->value] ?? 0,
                'archives' => $docCounts[DocumentStatus::ARCHIVE->value] ?? 0,
                'by_status' => $docCounts,
            ],
            'taches' => [
                'creees' => $taskCounts[TaskStatus::CREEE->value] ?? 0,
                'affectees' => $taskCounts[TaskStatus::AFFECTEE->value] ?? 0,
                'non_affectees' => $taskCounts[TaskStatus::CREEE->value] ?? 0,
                'en_cours' => $taskCounts[TaskStatus::EN_COURS->value] ?? 0,
                'transmises' => $taskCounts[TaskStatus::TRANSMISE->value] ?? 0,
                'en_validation' => ($taskCounts[TaskStatus::EN_VALIDATION_BUREAU->value] ?? 0)
                    + ($taskCounts[TaskStatus::EN_VALIDATION_DIVISION->value] ?? 0)
                    + ($taskCounts[TaskStatus::EN_DECISION_DIRECTION->value] ?? 0)
                    + ($taskCounts[TaskStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
                'retournees' => $taskCounts[TaskStatus::RETOURNEE_CORRECTION->value] ?? 0,
                'bloquees' => $taskCounts[TaskStatus::BLOQUEE->value] ?? 0,
                'terminees' => ($taskCounts[TaskStatus::TERMINEE->value] ?? 0) + ($taskCounts[TaskStatus::CLOTUREE->value] ?? 0),
                'urgentes' => $urgent,
                'en_retard' => $overdue,
                'by_status' => $taskCounts,
            ],
            'validations' => [
                'bureau_attente' => ($docCounts[DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value] ?? 0) + ($docCounts[DocumentStatus::EN_ATTENTE_VALIDATION->value] ?? 0),
                'division_attente' => $docCounts[DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value] ?? 0,
                'direction_attente' => $docCounts[DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value] ?? 0,
                'retours' => $docCounts[DocumentStatus::RETOURNE_CORRECTION->value] ?? 0,
                'rejets' => $docCounts[DocumentStatus::REJETE->value] ?? 0,
                'blocages' => $docCounts[DocumentStatus::BLOQUE->value] ?? 0,
            ],
            'delais_heures' => $delays,
            'by_bureau' => method_exists($this->documents, 'countByBureauForUser')
                ? $this->documents->countByBureauForUser($user)
                : [],
        ];
    }

    /** @return array<string, mixed> */
    private function technicalIndicators(): array
    {
        $allUsers = $this->users->findBy([]);
        $active = count(array_filter($allUsers, static fn (User $u): bool => $u->isActif()));

        return [
            'role' => 'administrateur',
            'technique' => [
                'utilisateurs_actifs' => $active,
                'utilisateurs_desactives' => count($allUsers) - $active,
                'bureaux_actifs' => count($this->bureaux->findBy(['actif' => true])),
                'types_documents_actifs' => (int) $this->em->getRepository(TypeDocument::class)
                    ->createQueryBuilder('td')->select('COUNT(td.id)')->andWhere('td.actif = true')->getQuery()->getSingleScalarResult(),
            ],
            'documents' => null,
            'taches' => null,
            'validations' => null,
            'delais_heures' => null,
        ];
    }
}
