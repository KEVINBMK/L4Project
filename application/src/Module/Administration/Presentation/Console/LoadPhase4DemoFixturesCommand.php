<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Console;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Entity\TypeDocument;
use App\Module\Notification\Application\Service\NotificationService;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Shared\Domain\Enum\ConfidentialityLevel;
use App\Shared\Domain\Enum\DeviationReason;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:fixtures:phase4-notifications-rapports',
    description: 'Ajoute des données de démonstration Phase 4 (idempotent, sans purge).',
)]
final class LoadPhase4DemoFixturesCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly HistoryFactory $historyFactory,
        private readonly NotificationService $notifications,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->em->getRepository(Document::class)->findOneBy(['reference' => 'DANTIC/2026/9401'])) {
            $io->note('Les données Phase 4 sont déjà présentes. Aucune purge.');

            return Command::SUCCESS;
        }

        $secretary = $this->user('secretaire@systra.local');
        $agent = $this->user('agent@systra.local');
        $chef = $this->user('chef.bureau@systra.local');
        $division = $this->user('chef.division@systra.local');
        $directrice = $this->user('directrice@systra.local');
        $applications = $this->bureau('APPLICATIONS');
        $reseaux = $this->bureau('RESEAUX_SYSTEMES');
        $note = $this->type('NOTE_ADMINISTRATIVE');

        if (!$secretary || !$agent || !$chef || !$division || !$directrice || !$applications || !$reseaux || !$note) {
            $io->error('Référentiels de base manquants.');

            return Command::FAILURE;
        }

        $samples = [
            ['DANTIC/2026/9401', 'Phase4 — retourné', DocumentStatus::RETOURNE_CORRECTION, TaskStatus::RETOURNEE_CORRECTION, Priority::NORMALE, $applications, false],
            ['DANTIC/2026/9402', 'Phase4 — bloqué', DocumentStatus::BLOQUE, TaskStatus::BLOQUEE, Priority::HAUTE, $applications, false],
            ['DANTIC/2026/9403', 'Phase4 — rejeté', DocumentStatus::REJETE, TaskStatus::REJETEE, Priority::NORMALE, $reseaux, false],
            ['DANTIC/2026/9404', 'Phase4 — validé', DocumentStatus::VALIDE, TaskStatus::TERMINEE, Priority::NORMALE, $applications, false],
            ['DANTIC/2026/9405', 'Phase4 — clôturé', DocumentStatus::CLOTURE, TaskStatus::CLOTUREE, Priority::BASSE, $applications, false],
            ['DANTIC/2026/9406', 'Phase4 — archivé', DocumentStatus::ARCHIVE, TaskStatus::CLOTUREE, Priority::BASSE, $reseaux, false],
            ['DANTIC/2026/9407', 'Phase4 — validation bureau', DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU, TaskStatus::EN_VALIDATION_BUREAU, Priority::URGENTE, $applications, false],
            ['DANTIC/2026/9408', 'Phase4 — validation division', DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION, TaskStatus::EN_VALIDATION_DIVISION, Priority::HAUTE, $reseaux, false],
            ['DANTIC/2026/9409', 'Phase4 — décision direction', DocumentStatus::EN_ATTENTE_DECISION_DIRECTION, TaskStatus::EN_DECISION_DIRECTION, Priority::HAUTE, $applications, false],
            ['DANTIC/2026/9410', 'Phase4 — tâche en retard', DocumentStatus::EN_TRAITEMENT, TaskStatus::EN_COURS, Priority::URGENTE, $applications, true],
        ];

        foreach ($samples as [$ref, $label, $docStatus, $taskStatus, $priority, $bureau, $overdue]) {
            $doc = $this->newDocument($ref, $label, $note, $bureau, $secretary, $docStatus);
            $task = (new Tache())
                ->setDocument($doc)
                ->setTitre('Traitement — '.$ref)
                ->setBureauResponsable($bureau)
                ->setCreateur($chef)
                ->setResponsableOfficiel($chef)
                ->setExecutantReel($agent)
                ->setMotifEcart(DeviationReason::APPUI)
                ->setPriorite($priority)
                ->setStatut($taskStatus)
                ->setEcheance($overdue ? new DateTimeImmutable('-2 days') : new DateTimeImmutable('+5 days'));
            $this->em->persist($task);
            $this->em->persist($this->historyFactory->create($doc, $secretary, EventType::RECEPTION, 'Réception Phase 4', null, $docStatus->value, $task));
            if ($docStatus === DocumentStatus::MIS_EN_ACTION || $docStatus === DocumentStatus::EN_TRAITEMENT || $overdue) {
                $this->em->persist($this->historyFactory->create($doc, $chef, EventType::MISE_EN_ACTION, 'Mise en action Phase 4', 'ENREGISTRE', 'MIS_EN_ACTION', $task));
            }
        }

        $this->notifications->notify($agent, 'Phase4 — tâche affectée', 'Notification non lue de démonstration.', NotificationType::TACHE_AFFECTEE, null, null, '/taches');
        $read = $this->notifications->notify($agent, 'Phase4 — dossier validé', 'Notification déjà lue.', NotificationType::DOSSIER_VALIDE, null, null, '/documents');
        $read->marquerCommeLue();
        $this->notifications->notify($chef, 'Phase4 — validation bureau', 'Dossier en attente de votre validation.', NotificationType::VALIDATION_BUREAU_REQUISE);
        $this->notifications->notify($division, 'Phase4 — validation division', 'Dossier en attente division.', NotificationType::VALIDATION_DIVISION_REQUISE);
        $this->notifications->notify($directrice, 'Phase4 — décision', 'Décision finale requise.', NotificationType::DECISION_DIRECTION_REQUISE);
        $this->notifications->notify($secretary, 'Phase4 — réception', 'Nouveau dossier enregistré.', NotificationType::INFO);

        $this->em->flush();
        $io->success('Données Phase 4 ajoutées (DANTIC/2026/9401 à 9410 + notifications). Aucune purge.');

        return Command::SUCCESS;
    }

    private function newDocument(
        string $reference,
        string $designation,
        TypeDocument $type,
        Bureau $bureau,
        User $creator,
        DocumentStatus $status,
    ): Document {
        $document = (new Document())
            ->setReference($reference)
            ->setDesignation($designation)
            ->setProvenance('Démonstration Phase 4')
            ->setDestination($bureau->getNom())
            ->setDateReception(new DateTimeImmutable('today'))
            ->setTypeDocument($type)
            ->setBureauCourant($bureau)
            ->setBureauOrigine($bureau)
            ->setCreePar($creator)
            ->setStatutCourant($status)
            ->setNiveauConfidentialite(ConfidentialityLevel::INTERNE);
        $this->em->persist($document);

        return $document;
    }

    private function user(string $email): ?User
    {
        return $this->em->getRepository(User::class)->findOneBy(['email' => $email]);
    }

    private function bureau(string $code): ?Bureau
    {
        return $this->em->getRepository(Bureau::class)->findOneBy(['code' => $code]);
    }

    private function type(string $code): ?TypeDocument
    {
        return $this->em->getRepository(TypeDocument::class)->findOneBy(['code' => $code]);
    }
}
