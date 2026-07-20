<?php

declare(strict_types=1);

namespace App\Module\Administration\Application\Service;

use App\Module\Administration\Application\Dto\ReportCriteria;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Tache\Application\Dto\TaskSearchCriteria;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use DateTimeImmutable;

final class ReportBuilderService
{
    public function __construct(
        private readonly DocumentVisibilityService $visibility,
        private readonly AdministrativeIndicatorService $indicators,
        private readonly DocumentRepository $documents,
        private readonly TacheRepository $tasks,
    ) {
    }

    /** @return array<string, mixed> */
    public function build(User $user, ReportCriteria $criteria): array
    {
        $role = $this->visibility->primaryDashboardRole($user);
        $indicators = $this->indicators->indicatorsFor($user, $criteria->du, $criteria->au);
        $meta = $this->metaForRole($role, $user);

        $documentRows = [];
        $taskRows = [];
        if ($role !== 'administrateur') {
            $docs = $this->documents->searchReport(
                $criteria->statut,
                $criteria->bureauPublicId,
                $criteria->typeCode,
                $criteria->du,
                $criteria->au,
                500,
                null,
                $user,
            );
            if (!$criteria->includeArchives) {
                $docs = array_values(array_filter(
                    $docs,
                    static fn ($d): bool => $d->getStatutCourant()->value !== 'ARCHIVE',
                ));
            }
            foreach ($docs as $document) {
                $documentRows[] = [
                    $document->getReference(),
                    $document->getDesignation(),
                    $document->getTypeDocument()?->getLibelle() ?? 'Non renseigné',
                    $document->getProvenance(),
                    $document->getBureauCourant()?->getNom() ?? 'Non renseigné',
                    $document->getStatutCourant()->label(),
                    $document->getDateReception()->format('d/m/Y'),
                ];
            }

            $taskSearch = new TaskSearchCriteria(
                bureauPublicId: $criteria->bureauPublicId,
                priorite: $criteria->priorite,
                page: 1,
                perPage: 200,
            );
            $tasks = $this->tasks->searchAdvanced($user, $taskSearch)['items'];
            foreach ($tasks as $task) {
                $taskRows[] = [
                    $task->getTitre(),
                    $task->getDocument()?->getReference() ?? 'Non renseigné',
                    $task->getStatut()->label(),
                    $task->getPriorite()->label(),
                    $task->getExecutantReel()?->getNomComplet() ?? 'Non renseigné',
                    $task->getEcheance()?->format('d/m/Y') ?? 'Non renseigné',
                ];
            }
        }

        return [
            'role_key' => $role,
            'title' => $meta['title'],
            'scope_label' => $meta['scope'],
            'description' => $meta['description'],
            'criteria' => $criteria,
            'indicators' => $indicators,
            'document_headers' => ['Référence', 'Désignation', 'Type', 'Provenance', 'Bureau', 'Statut', 'Date réception'],
            'document_rows' => $documentRows,
            'task_headers' => ['Titre', 'Document', 'Statut', 'Priorité', 'Exécutant', 'Échéance'],
            'task_rows' => $taskRows,
            'generated_at' => new DateTimeImmutable(),
            'generated_by' => $user->getNomComplet(),
            'filename_slug' => $meta['slug'],
        ];
    }

    /** @return array{title: string, scope: string, description: string, slug: string} */
    private function metaForRole(string $role, User $user): array
    {
        return match ($role) {
            'administrateur' => [
                'title' => 'Rapport technique',
                'scope' => 'Administration SYSTRA',
                'description' => 'Indicateurs techniques uniquement (aucun contenu métier confidentiel).',
                'slug' => 'technique',
            ],
            'secretariat' => [
                'title' => 'Suivi administratif',
                'scope' => 'Secrétariat DANTIC',
                'description' => 'Réceptions, enregistrements et transmissions.',
                'slug' => 'secretariat',
            ],
            'chef_bureau' => [
                'title' => 'Rapport du bureau',
                'scope' => $user->getBureau()?->getNom() ?? 'Bureau',
                'description' => 'Charge, validations bureau, retards et blocages.',
                'slug' => 'bureau-'.mb_strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $user->getBureau()?->getCode() ?? 'local') ?? 'local'),
            ],
            'chef_division' => [
                'title' => 'Rapport de division',
                'scope' => 'Périmètre DANTIC',
                'description' => 'Comparaison des bureaux, validations division, retards.',
                'slug' => 'division',
            ],
            'directrice' => [
                'title' => 'Rapport global DANTIC',
                'scope' => 'Direction DANTIC, Ministère du Plan',
                'description' => 'Volume, décisions finales, délais et répartition.',
                'slug' => 'global-dantic',
            ],
            default => [
                'title' => 'Rapport personnel',
                'scope' => $user->getNomComplet(),
                'description' => 'Tâches, retards, retours et actions personnelles.',
                'slug' => 'personnel',
            ],
        };
    }
}
