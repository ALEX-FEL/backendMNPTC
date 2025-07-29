<?php

namespace App\Service\Projet;

use App\Entity\Forms\ListeForms;
use App\Entity\Projet\Livrable;
use App\Entity\Projet\Tache;
use App\Entity\Core\User;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\LivrableRepository;
use Doctrine\ORM\EntityManagerInterface;

class TaskCreationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $userRepository,
        private LivrableRepository $livrableRepository
    ) {}

    public function createTasksForFormSubmission(
        ListeForms $formulaire,
        string $submissionId,
        \DateTimeInterface $submissionDate,
        ?User $demandeur = null,
        array $valeursChamps = [],
        array $approbateursExtraIds = [] // 👈 ajoute ici
    ): bool {
        $existingSubmission = $this->em->getRepository('App\Entity\Forms\ValeurChamp')->findOneBy([
            'submissionId' => $submissionId,
            'formulaire' => $formulaire,
        ]);

        if ($existingSubmission && $existingSubmission->getCreatedAt() < new \DateTimeImmutable()) {
            return false;
        }

     

        // Récupération des ValeurChamp pour la soumission
        $valeursChamps = $this->em->getRepository('App\Entity\Forms\ValeurChamp')->findBy([
            'submissionId' => $submissionId,
            'formulaire' => $formulaire,
        ]);

        // Récupère les approbateurs déclarés sur le formulaire
        $approbateurs = $formulaire->getApprobateurs() ?? [];

        // 🔁 Fusionne avec les approbateurs supplémentaires passés en argument
        $approbateurs = array_unique(array_merge($approbateurs, $approbateursExtraIds));

        // Récupération des validateurs
        $validateurs = $formulaire->getValidateurs() ?? [];

        $projet = $formulaire->getProjet();
        $created = false;

        if (!$projet) {
            return false;
        }

        // Création ou récupération du livrable "Validation"
        $livrable = $this->livrableRepository->findOneBy([
            'projet' => $projet,
            'nomLivrable' => 'Validation',
            'isDelete' => false,
        ]);

        if (!$livrable) {
            $livrable = new Livrable();
            $livrable->setNomLivrable('Validation');
            $livrable->setProjet($projet);
            $livrable->setDateDebut($submissionDate);
            $livrable->setDateFin((new \DateTime($submissionDate->format('Y-m-d H:i:s')))->modify('+5 days'));
            $this->em->persist($livrable);
        }

        // Création des tâches pour tous les approbateurs (classiques + extra)
        foreach ($approbateurs as $userId) {
            if ($demandeur && $demandeur->getId() === $userId) {
                continue; // 🔴 Ne pas créer de tâche pour l’initiateur
            }
        
            $user = $this->userRepository->find($userId);
            if ($user instanceof User) {
                $taskName = sprintf(
                    'Approbation du formulaire %s par %s',
                    $formulaire->getNom() ?? 'sans nom',
                    $demandeur ? ($demandeur->getLastName() . ' ' . ($demandeur->getFirstName() ?? '')) : 'Anonyme'
                );
                $this->createTask($formulaire, $user, $taskName, $submissionDate, $projet, $livrable);
                $created = true;
            }
        }
        

        // Création des tâches pour les validateurs
        foreach ($validateurs as $userId) {
            if ($demandeur && $demandeur->getId() === $userId) {
                continue;
            }
            $user = $this->userRepository->find($userId);
            if ($user instanceof User) {
                $taskName = sprintf(
                    'Validation du formulaire %s par %s',
                    $formulaire->getNom() ?? 'sans nom',
                    $demandeur ? ($demandeur->getLastName() . ' ' . ($demandeur->getFirstName() ?? '')) : 'Anonyme'
                );
                $this->createTask($formulaire, $user, $taskName, $submissionDate, $projet, $livrable);
                $created = true;
            }
        }

        if ($created) {
            $this->em->flush();
        }

        return $created;
    }

    private function createTask(
        ListeForms $formulaire,
        User $responsable,
        string $taskName,
        \DateTimeInterface $submissionDate,
        ?\App\Entity\Projet\Projet $projet,
        Livrable $livrable
    ): void {
        $tache = new Tache();
        $tache->setNomTache($taskName);
        $tache->setProjet($projet);
        $tache->setLivrable($livrable);
        $tache->setResponsable($responsable);
        $tache->setStatut('Pas Commencé');
        $tache->setDateDebut($submissionDate);
        $tache->setDateFin((new \DateTime($submissionDate->format('Y-m-d H:i:s')))->modify('+5 days'));
        $this->em->persist($tache);
    }
}
