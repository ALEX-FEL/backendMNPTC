<?php

namespace App\Service\Projet;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\ListeTacheRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use Doctrine\ORM\EntityManagerInterface;
use IntlDateFormatter;

class TachePeriodiciteService
{
    private EntityManagerInterface $entityManager;
    private TacheRepository $tacheRepository;
    private ListeTacheRepository $listeTacheRepository;
    private LivrableRepository $livrableRepository;
    private ProjetRepository $projetRepository;
    private UserRepository $userRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        TacheRepository $tacheRepository,
        ListeTacheRepository $listeTacheRepository,
        LivrableRepository $livrableRepository,
        ProjetRepository $projetRepository,
        UserRepository $userRepository
    ) {
        $this->entityManager = $entityManager;
        $this->tacheRepository = $tacheRepository;
        $this->listeTacheRepository = $listeTacheRepository;
        $this->livrableRepository = $livrableRepository;
        $this->projetRepository = $projetRepository;
        $this->userRepository = $userRepository;
    }

    public function genererTachesPeriodiques(): void
    {
        $now = new \DateTime();
        $listeTaches = $this->listeTacheRepository->findBy(['isDelete' => false]);

        foreach ($listeTaches as $listeTache) {
            $periodicite = $listeTache->getPeriodicite();
            if (!$periodicite) {
                continue;
            }

            $modeleTache = $listeTache->getModele();
            if (!$modeleTache) {
                continue;
            }

            $livrables = $modeleTache->getLivrables()->filter(fn($livrable) =>
                !$livrable->getDelete() &&
                $livrable->getProjet() &&
                $livrable->getProjet()->isActif() &&
                !$livrable->getProjet()->getDelete() &&
                (!$livrable->getProjet()->getDateFin() || $now <= $livrable->getProjet()->getDateFin())
            );

            if ($livrables->isEmpty()) {
                continue;
            }

            foreach ($livrables as $livrable) {
                if ($periodicite === 'Jour') {
                    $debutSemaine = (clone $now)->modify('monday this week')->setTime(0, 0);
                    $finSemaine = (clone $now)->modify('friday this week')->setTime(0, 0);
                    $period = new \DatePeriod($debutSemaine, new \DateInterval('P1D'), $finSemaine->modify('+1 day'));

                    foreach ($period as $jour) {
                        if (in_array($jour->format('N'), [6, 7])) {
                            continue; // Exclure samedi et dimanche
                        }
                        $dateDebut = clone $jour;
                        $dateFin = (clone $jour)->setTime(18, 59, 59);
                        if ($dateFin >= $now) { // Ignorer les jours passés
                            $this->creerTachePourLivrable($livrable, $listeTache, $dateDebut, $dateFin, $periodicite, $now);
                        }
                    }
                } elseif ($periodicite === 'Semaine') {
                    $dateDebut = (clone $now)->modify('monday this week')->setTime(0, 0);
                    $dateFin = $this->calculerDateFin($periodicite, clone $dateDebut);
                    if ($dateFin >= $now && !$this->tacheRepository->findActiveTacheForPeriod($livrable, $listeTache, $dateDebut, $dateFin)) {
                        $this->creerTachePourLivrable($livrable, $listeTache, $dateDebut, $dateFin, $periodicite, $now);
                    }
                } elseif ($periodicite === 'Mois') {
                    $dateDebut = (clone $now)->modify('first day of this month')->setTime(0, 0);
                    $dateFin = $this->calculerDateFin($periodicite, clone $dateDebut);
                    if ($dateFin >= $now && !$this->tacheRepository->findActiveTacheForPeriod($livrable, $listeTache, $dateDebut, $dateFin)) {
                        $this->creerTachePourLivrable($livrable, $listeTache, $dateDebut, $dateFin, $periodicite, $now);
                    }
                }
            }
        }

        $this->archiverTachesPassees('Jour');
        $this->archiverTachesPassees('Semaine');
        $this->archiverTachesPassees('Mois');

        $this->entityManager->flush();
    }

    private function creerTachePourLivrable($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin, string $periodicite, \DateTime $now): void
    {
        $dateDebut->setTime(0, 0, 0);
        // $dateFin->setTime(0, 0, 0);

        // Ignorer les tâches pour les périodes passées
        if ($dateFin < $now) {
            return;
        }

        $projet = $livrable->getProjet();
        if ($projet->getDateFin() && $dateFin > $projet->getDateFin()) {
            return;
        }

        $utilisateurs = $this->resoudreUtilisateursPourListeTache($listeTache);

        foreach ($utilisateurs as $user) {
            $this->tacheRepository->markTasksWithoutDatesAsDeleted($livrable, $listeTache, $user);

            $activeTache = $this->tacheRepository->findActiveTacheForUserPeriod($livrable, $listeTache, $dateDebut, $dateFin, $user);
            if ($activeTache) {
                continue;
            }

            // Vérifier si une tâche archivée existe pour éviter de recréer
            $archivedTache = $this->tacheRepository->findArchivedTacheForUserPeriod($livrable, $listeTache, $dateDebut, $dateFin, $user);
            if ($archivedTache) {
                continue;
            }

            $deletedTache = $this->tacheRepository->findDeletedTacheForUserPeriod($livrable, $listeTache, $dateDebut, $dateFin, $user);
            if ($deletedTache) {
                if ($deletedTache->getDateFin() >= $now) {
                    $deletedTache->setDelete(false);
                    $deletedTache->setDateDebut($dateDebut);
                    $deletedTache->setDateFin($dateFin);
                    if ($user !== null) {
                        $deletedTache->setResponsable($user);
                    }
                    $this->entityManager->persist($deletedTache);
                }
            } else {
                $newTache = new Tache();
                $newTache->setNomTache($this->genererNomTache($listeTache->getNomTache(), $periodicite, $dateDebut));
                $newTache->setListeTache($listeTache);
                $newTache->setLivrable($livrable);
                $newTache->setProjet($projet);
                $newTache->setDateDebut($dateDebut);
                $newTache->setDateFin($dateFin);
                $newTache->setDelete(false);
                if ($user !== null) {
                    $newTache->setResponsable($user);
                }
                $this->entityManager->persist($newTache);
            }
        }
    }

    private function resoudreUtilisateursPourListeTache($listeTache): array
    {
        $utilisateurs = [];

        if ($listeTache->getIsAll()) {
            $utilisateursData = $this->userRepository->finduserByType(42);
            $ids = array_unique(array_column($utilisateursData, 'id'));
            $utilisateurs = $this->userRepository->findBy(['id' => $ids]);
        } elseif ($listeTache->getGroupe()) {
            $groupeData = $listeTache->getGroupe();
            if (!is_string($groupeData)) {
                return [];
            }
            $groupeIds = json_decode($groupeData, true) ?? [];
            if (!is_array($groupeIds) || empty($groupeIds)) {
                return [];
            }
            $groupeIds = array_unique($groupeIds);
            $users = $this->listeTacheRepository->getUsersFromJson($groupeIds);
            foreach ($users as $user) {
                if (is_object($user) && method_exists($user, 'getId')) {
                    $utilisateurs[] = $user;
                }
            }
            $utilisateurs = array_unique($utilisateurs, SORT_REGULAR);
        } else {
            $responsable = $listeTache->getResponsable();
            $utilisateurs = $responsable ? [$responsable] : [null];
        }

        return $utilisateurs;
    }

    private function genererNomTache(string $nomBase, string $periodicite, \DateTimeInterface $date): string
    {
        switch ($periodicite) {
            case 'Jour':
                $suffix = ' du ' . $date->format('d/m/Y');
                break;
            case 'Semaine':
                $suffix = ' S' . $date->format('W');
                break;
            case 'Mois':
                $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE, null, null, 'LLLL');
                $moisFr = ucfirst($formatter->format($date));
                $suffix = ' du ' . $moisFr . ' ' . $date->format('Y');
                break;
            default:
                $suffix = '';
        }
        return $nomBase . $suffix;
    }

    private function calculerDateFin(string $periodicite, \DateTime $dateDebut): \DateTime
    {
        $dateFin = clone $dateDebut;
        switch ($periodicite) {
            case 'Jour':
                break;
            case 'Semaine':
                $dateFin->modify('friday this week');
                break;
            case 'Mois':
                $dateFin->modify('last day of this month');
                break;
        }
        return $dateFin;
    }

    private function archiverTachesPassees(string $periodicite): void
    {
        $now = new \DateTime();

        switch ($periodicite) {
            case 'Jour':
                $dateLimite = (clone $now)->modify('-1 day');
                break;
            case 'Semaine':
                $dateLimite = (clone $now)->modify('last sunday')->modify('-1 week');
                break;
            case 'Mois':
                $dateLimite = (clone $now)->modify('last day of last month');
                break;
            default:
                return;
        }

        $tachesToArchive = $this->tacheRepository->findTachesPassees($dateLimite, $periodicite);
        foreach ($tachesToArchive as $tache) {
            $tache->setIsArchive(true);
            $this->entityManager->persist($tache);
        }
    }
}