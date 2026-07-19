<?php

declare(strict_types=1);

namespace App\Module\Administration\Infrastructure\Command;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\TransitionAction;
use DateTimeImmutable;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'systra:detecter-blocages', description: 'Déclare les tâches échues comme bloquées.')]
final class DetectOverdueTasksCommand extends Command
{
    public function __construct(
        private readonly TacheRepository $tasks,
        private readonly UserRepository $users,
        private readonly DocumentTransitionService $transitionService,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $system = $this->users->findOneBy(['email' => 'systeme@systra.local']);
        if (!$system) {
            $io->error('Utilisateur technique système introuvable. Exécutez les migrations de données de démonstration.');
            return Command::FAILURE;
        }

        $count = 0;
        foreach ($this->tasks->findOverdue(new DateTimeImmutable()) as $task) {
            $this->transitionService->apply(
                $task->getDocument(),
                TransitionAction::BLOQUER,
                $system,
                $task,
                'Délai dépassé automatiquement',
                'Détection planifiée des tâches échues.',
            );
            ++$count;
        }
        $io->success(sprintf('%d tâche(s) bloquée(s).', $count));
        return Command::SUCCESS;
    }
}
