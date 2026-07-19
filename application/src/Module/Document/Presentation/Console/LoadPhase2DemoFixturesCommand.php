<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Console;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Entity\TypeDocument;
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
    name: 'app:fixtures:phase2-documents-taches',
    description: 'Ajoute des données de démonstration Phase 2 (idempotent, sans purge).',
)]
final class LoadPhase2DemoFixturesCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly HistoryFactory $historyFactory,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->em->getRepository(Document::class)->findOneBy(['reference' => 'DANTIC/2026/9001'])) {
            $io->note('Les données Phase 2 sont déjà présentes. Aucune purge ni modification.');

            return Command::SUCCESS;
        }

        $secretary = $this->user('secretaire@systra.local');
        $agent = $this->user('agent@systra.local');
        $chef = $this->user('chef.bureau@systra.local');
        $applications = $this->bureau('APPLICATIONS');
        $reseaux = $this->bureau('RESEAUX_SYSTEMES');
        $note = $this->type('NOTE_ADMINISTRATIVE');
        $accuse = $this->type('COURRIER_SIMPLE');

        if (!$secretary || !$agent || !$chef || !$applications || !$reseaux || !$note || !$accuse) {
            $io->error('Référentiels de base manquants.');

            return Command::FAILURE;
        }

        $docUnassigned = $this->newDocument('DANTIC/2026/9001', 'Note non affectée — démo Phase 2', $note, $applications, $secretary, DocumentStatus::ENREGISTRE);
        $this->em->persist($this->historyFactory->create($docUnassigned, $secretary, EventType::RECEPTION, 'Réception et enregistrement', null, 'ENREGISTRE'));

        $docForeign = $this->newDocument('DANTIC/2026/9002', 'Dossier bureau Réseaux — hors périmètre agent Applications', $accuse, $reseaux, $secretary, DocumentStatus::ENREGISTRE);
        $this->em->persist($this->historyFactory->create($docForeign, $secretary, EventType::RECEPTION, 'Réception dossier Réseaux', null, 'ENREGISTRE'));

        $docEnCours = $this->newDocument('DANTIC/2026/9003', 'Dossier en traitement — Phase 2', $note, $applications, $secretary, DocumentStatus::EN_TRAITEMENT);
        $taskEnCours = (new Tache())
            ->setDocument($docEnCours)
            ->setTitre('Traitement en cours — démo')
            ->setDescription('Instruction de démonstration')
            ->setBureauResponsable($applications)
            ->setCreateur($chef)
            ->setResponsableOfficiel($chef)
            ->setExecutantReel($agent)
            ->setMotifEcart(DeviationReason::APPUI)
            ->setPriorite(Priority::HAUTE)
            ->setEcheance(new DateTimeImmutable('+3 days'))
            ->setStatut(TaskStatus::EN_COURS);
        $taskEnCours->demarrer();
        $this->em->persist($taskEnCours);
        $this->em->persist($this->historyFactory->create($docEnCours, $agent, EventType::TRAITEMENT, 'Démarrage du traitement', 'AFFECTE', 'EN_TRAITEMENT', $taskEnCours));

        $docTransmis = $this->newDocument('DANTIC/2026/9004', 'Dossier transmis — prépare Phase 3', $note, $applications, $secretary, DocumentStatus::TRANSMIS);
        $taskTransmis = (new Tache())
            ->setDocument($docTransmis)
            ->setTitre('Transmission — démo')
            ->setBureauResponsable($applications)
            ->setCreateur($chef)
            ->setResponsableOfficiel($chef)
            ->setExecutantReel($agent)
            ->setMotifEcart(DeviationReason::DELEGATION)
            ->setPriorite(Priority::NORMALE)
            ->setStatut(TaskStatus::TRANSMISE);
        $taskTransmis->demarrer();
        $taskTransmis->transmettre();
        $this->em->persist($taskTransmis);
        $this->em->persist($this->historyFactory->create($docTransmis, $agent, EventType::TRANSMISSION, 'Transmission du dossier', 'EN_TRAITEMENT', 'TRANSMIS', $taskTransmis));

        $docAffecte = $this->newDocument('DANTIC/2026/9005', 'Dossier avec tâche affectée — Phase 2', $note, $applications, $secretary, DocumentStatus::AFFECTE);
        $taskAffectee = (new Tache())
            ->setDocument($docAffecte)
            ->setTitre('Affectation officielle — démo')
            ->setBureauResponsable($applications)
            ->setCreateur($chef)
            ->setResponsableOfficiel($chef)
            ->setExecutantReel($agent)
            ->setMotifEcart(DeviationReason::ABSENCE)
            ->setPriorite(Priority::URGENTE)
            ->setStatut(TaskStatus::AFFECTEE);
        $this->em->persist($taskAffectee);
        $this->em->persist($this->historyFactory->create($docAffecte, $chef, EventType::AFFECTATION, 'Affectation de la tâche', 'MIS_EN_ACTION', 'AFFECTE', $taskAffectee, 'Absence'));

        $this->em->flush();
        $io->success('Données Phase 2 ajoutées (DANTIC/2026/9001 à 9005). Aucune purge effectuée.');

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
            ->setProvenance('Démonstration Phase 2')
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
