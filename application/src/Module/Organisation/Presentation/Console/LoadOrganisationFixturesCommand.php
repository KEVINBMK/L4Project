<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Console;

use App\Module\Organisation\Infrastructure\DataFixtures\OrganisationDemoFixtures;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:fixtures:organisation',
    description: 'Charge les fixtures d’organisation de démonstration (refusée si la base contient déjà des utilisateurs).',
)]
final class LoadOrganisationFixturesCommand extends Command
{
    public function __construct(private readonly OrganisationDemoFixtures $fixtures)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('force-empty-check', null, InputOption::VALUE_NONE, 'Option documentaire : le refus sur base peuplée est toujours actif.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($this->fixtures->hasExistingUsers()) {
            $io->error('Chargement refusé : des utilisateurs existent déjà dans la base.');
            $io->note('Les fixtures de démonstration ne doivent pas écraser une base peuplée. Utilisez une base vide ou les seeds de migration.');

            return Command::FAILURE;
        }

        try {
            $created = $this->fixtures->load();
        } catch (\Throwable $exception) {
            $io->error($exception->getMessage());

            return Command::FAILURE;
        }

        $io->success(sprintf('%d comptes de démonstration créés.', count($created)));
        $io->listing($created);
        $io->writeln('Mots de passe locaux documentés dans application/README.md (données fictives uniquement).');

        return Command::SUCCESS;
    }
}
