<?php

namespace App\Command;

use App\Service\Projet\TachePeriodiciteService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:generer-taches', // ← LE NOM DOIT ÊTRE ICI
    description: 'Génère les tâches périodiques.',
)]
class GenererTachesCommand extends Command
{
    private TachePeriodiciteService $tachePeriodiciteService;

    public function __construct(TachePeriodiciteService $tachePeriodiciteService)
    {
        $this->tachePeriodiciteService = $tachePeriodiciteService;
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->tachePeriodiciteService->genererTachesPeriodiques();
        $output->writeln('Tâches générées avec succès !');
        return Command::SUCCESS;
    }
}
