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

class TachePeriodiciteService_old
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

    public function genererTachesPeriodiquesOLD(): void
    {
        $now = new \DateTime();
        $listeTaches = $this->listeTacheRepository->findAll();

        foreach ($listeTaches as $listeTache) {
            $periodicite = $listeTache->getPeriodicite();
            if (!$periodicite || $listeTache->getDelete()) {
                continue;
            }

            $modeleTache = $listeTache->getModele();
            if (!$modeleTache) {
                continue;
            }

            $livrables = $modeleTache->getLivrables();
            if (!$livrables || $livrables->isEmpty()) {
                continue;
            }

            // Archiver les tâches passées
            $this->archiverTachesPassees($periodicite);

            foreach ($livrables as $livrable) {
                $projet = $livrable->getProjet();

                if ($livrable->getDelete() || !$projet || !$projet->isActif() || $projet->getDelete()) {
                    continue;
                }

                if ($projet->getDateFin() && $now > $projet->getDateFin()) {
                    continue;
                }

                if ($periodicite === 'Jour') {
                    $this->creerTachePourLivrable($livrable, $listeTache, $now);
                } elseif (in_array($periodicite, ['Semaine', 'Mois']) && $now->format('d') === '01') {
                    $nouveauLivrable = clone $livrable;
                    $nouveauLivrable->setNomLivrable($livrable->getNomLivrable() . ' (du ' . $now->format('Y-m') . ')');
                    $this->entityManager->persist($nouveauLivrable);

                    $this->creerTachePourLivrable($nouveauLivrable, $listeTache, $now);
                }
            }
        }

        $this->entityManager->flush();
    }


    private function creerTachePourLivrable($livrable, $listeTache, \DateTime $dateReference): void
    {
        $periodicite = $listeTache->getPeriodicite();
        $dateDebut = clone $dateReference;
        $dateFin = $this->calculerDateFin($periodicite, clone $dateDebut);
    
        $dateDebut->setTime(0, 0, 0);
        $dateFin->setTime(0, 0, 0);
    
        $projet = $livrable->getProjet();
        if ($projet->getDateFin() && $dateFin > $projet->getDateFin()) {
            return;
        }
    
        $utilisateurs = [];
    
        if ($listeTache->getIsAll()) {
            $utilisateursData = $this->userRepository->finduserByType(42);
            $ids = array_map(fn($u) => $u['id'], $utilisateursData);
            $utilisateurs = $this->userRepository->findBy(['id' => $ids]); 
        } elseif ($listeTache->getGroupe()) {
            $groupeData = $listeTache->getGroupe();

            if (is_string($groupeData)) {
                $groupeIds = json_decode($groupeData, true) ?? [];
            } elseif (is_array($groupeData)) {
                $groupeIds = $groupeData;
            } else {
                $groupeIds = [];
            }
            $utilisateurs = $this->listeTacheRepository->getUsersFromJson($groupeIds);
        } elseif ($listeTache->getResponsable()) {
            $utilisateurs[] = $listeTache->getResponsable();
        }
    
        if (empty($utilisateurs)) {
            $utilisateurs = [null];
        }
    
        foreach ($utilisateurs as $user) {
            $activeTache = $this->tacheRepository->findActiveTacheForUserPeriod($livrable, $listeTache, $dateDebut, $dateFin, $user);
            if ($activeTache) {
                continue;
            }
    
            $deletedTache = $this->tacheRepository->findDeletedTacheForUserPeriod($livrable, $listeTache, $dateDebut, $dateFin, $user);
            if ($deletedTache) {
                $deletedTache->setDelete(false);
                $deletedTache->setDateDebut($dateDebut);
                $deletedTache->setDateFin($dateFin);
                if ($user !== null) {
                    $deletedTache->setResponsable($user);
                }
                $this->entityManager->persist($deletedTache);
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
    



    // private function creerTachePourLivrable($livrable, $listeTache, \DateTime $dateReference): void
    // {
    //     $periodicite = $listeTache->getPeriodicite();
    //     $dateDebut = clone $dateReference;
    //     $dateFin = $this->calculerDateFin($periodicite, clone $dateDebut);

    //     $projet = $livrable->getProjet();
    //     if ($projet->getDateFin() && $dateFin > $projet->getDateFin()) {
    //         return;
    //     }

    //     $activeTache = $this->tacheRepository->findActiveTacheForPeriod($livrable, $listeTache, $dateDebut, $dateFin);
    //     if ($activeTache) {
    //         return;
    //     }

    //     $deletedTache = $this->tacheRepository->findDeletedTacheForPeriod($livrable, $listeTache, $dateDebut, $dateFin);
    //     if ($deletedTache) {
    //         $deletedTache->setDelete(false);
    //         $deletedTache->setDateDebut($dateDebut);
    //         $deletedTache->setDateFin($dateFin);
    //         $this->entityManager->persist($deletedTache);
    //     } else {
    //         $newTache = new Tache();
    //         $newTache->setNomTache($this->genererNomTache($listeTache->getNomTache(), $periodicite, $dateDebut));
    //         $newTache->setLivrable($livrable);
    //         $newTache->setProjet($projet);
    //         $newTache->setListeTache($listeTache);
    //         $newTache->setDateDebut($dateDebut);
    //         $newTache->setDateFin($dateFin);
    //         $newTache->setDelete(false);
    //         $this->entityManager->persist($newTache);
    //     }
    // } 

    private function genererNomTache(string $nomBase, string $periodicite, \DateTime $date): string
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
                $suffix = ' du ' . $moisFr;
                break;
            default:
                $suffix = '';
        }

        return $nomBase . $suffix;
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
                $dateLimite = (clone $now)->modify('first day of last month');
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

    private function calculerDateFin(string $periodicite, \DateTime $dateDebut): \DateTime
    {
        switch ($periodicite) {
            case 'Jour':
                return clone $dateDebut;
            case 'Semaine':
                $dateDebut->modify('this monday');
                return (clone $dateDebut)->modify('this friday');
            case 'Mois':
                $dateDebut->modify('first day of this month');
                return (clone $dateDebut)->modify('last day of this month');
            default:
                return clone $dateDebut;
        }
    }
}
