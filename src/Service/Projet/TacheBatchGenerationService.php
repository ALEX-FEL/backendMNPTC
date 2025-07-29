<?php

namespace App\Service\Projet;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\ListeTacheRepository;
use Doctrine\ORM\EntityManagerInterface;
use IntlDateFormatter;

class TacheBatchGenerationService
{
    private EntityManagerInterface $entityManager;
    private TacheRepository $tacheRepository;
    private ListeTacheRepository $listeTacheRepository;
    private UserRepository $userRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        TacheRepository $tacheRepository,
        ListeTacheRepository $listeTacheRepository,
        UserRepository $userRepository
    ) {
        $this->entityManager = $entityManager;
        $this->tacheRepository = $tacheRepository;
        $this->listeTacheRepository = $listeTacheRepository;
        $this->userRepository = $userRepository;
    }

    public function genererToutesLesTaches(): void
    {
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

            foreach ($livrables as $livrable) {
                $projet = $livrable->getProjet();

                if (
                    $livrable->getDelete() ||
                    !$projet ||
                    !$projet->isActif() ||
                    $projet->getDelete() ||
                    !$projet->getDateDebut() ||
                    !$projet->getDateFin()
                ) {
                    continue;
                }

                $debut = $projet->getDateDebut();
                if (!$debut instanceof \DateTime) {
                    $debut = new \DateTime($debut->format('Y-m-d H:i:s'));
                }
                $debut = clone $debut;
                $debut->setTime(0, 0, 0);

                $fin = $projet->getDateFin();
                if (!$fin instanceof \DateTime) {
                    $fin = new \DateTime($fin->format('Y-m-d H:i:s'));
                }
                $fin = clone $fin;
                $fin->setTime(0, 0, 0);
                while ($debut <= $fin) {
                    $this->creerTachePourLivrable($livrable, $listeTache, clone $debut);

                    switch (strtolower($periodicite)) {
                        case 'jour':
                            $debut->modify('+1 day');
                            break;
                        case 'semaine':
                            $debut->modify('next monday');
                            break;
                        case 'mois':
                            $debut->modify('first day of next month');
                            break;
                        default:
                            $debut->modify('+1 day');
                            break;
                    }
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
            // correction: méthode avec majuscule 'U'
            $utilisateurs = $this->userRepository->findUserByType(42);
        } elseif ($listeTache->getGroupe()) {
            $groupe = $listeTache->getGroupe();

            if (is_string($groupe)) {
                $groupeIds = json_decode($groupe, true) ?? [];
            } elseif (is_array($groupe)) {
                $groupeIds = $groupe;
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

    private function genererNomTache(string $nomBase, string $periodicite, \DateTime $date): string
    {
        switch (strtolower($periodicite)) {
            case 'jour':
                $suffix = ' du ' . $date->format('d/m/Y');
                break;
            case 'semaine':
                $suffix = ' S' . $date->format('W');
                break;
            case 'mois':
                $suffix = ' du ' . $date->format('F Y');
                break;
            default:
                $suffix = '';
        }

        return $nomBase . $suffix;
    }

    private function calculerDateFin(string $periodicite, \DateTime $dateDebut): \DateTime
    {
        switch (strtolower($periodicite)) {
            case 'jour':
                return clone $dateDebut;
            case 'semaine':
                $dateDebut->modify('this monday');
                return (clone $dateDebut)->modify('this friday');
            case 'mois':
                $dateDebut->modify('first day of this month');
                return (clone $dateDebut)->modify('last day of this month');
            default:
                return clone $dateDebut;
        }
    }
}
