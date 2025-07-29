<?php

namespace App\Service\Core;

use App\Entity\Core\Notification;
use App\Entity\Core\User;
use App\Entity\Projet\Actualite;
use App\Entity\Projet\Projet;
use App\Entity\Projet\Tache;
use Doctrine\ORM\EntityManagerInterface;

class NotificationService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function createTaskCompletedNotification(Tache $tache, User $recipient): void
    {
        if (in_array($tache->getStatut(), ['Fait', 'Terminé', 'Archivé'])) {
            $notification = new Notification();
            $notification->setType('TASK_COMPLETED');
            $notification->setMessage(sprintf('La tâche "%s" est terminée.', $tache->getNomTache()));
            $notification->setTache($tache);
            $notification->setUser($recipient);
            $notification->setProjet($tache->getProjet());

            $this->entityManager->persist($notification);
            $this->entityManager->flush();
        }
    }

    public function createTaskLateNotification(Tache $tache, User $recipient): void
    {
        $now = new \DateTimeImmutable();
        if (in_array($tache->getStatut(), ['En Cours', 'Pas Commencé']) && $tache->getDateFin() < $now) {
            $notification = new Notification();
            $notification->setType('TASK_LATE');
            $notification->setMessage(sprintf('La tâche "%s" est en retard (échéance : %s).', 
                $tache->getNomTache(), 
                $tache->getDateFin()->format('d/m/Y H:i')
            ));
            $notification->setTache($tache);
            $notification->setUser($recipient);
            $notification->setProjet($tache->getProjet());

            $this->entityManager->persist($notification);
            $this->entityManager->flush();
        }
    }

    public function createNewSubtaskNotification(Tache $subtask, User $recipient): void
    {
        if ($subtask->getParentTache()) {
            $notification = new Notification();
            $notification->setType('NEW_SUBTASK');
            $notification->setMessage(sprintf('Nouvelle sous-tâche "%s" ajoutée à la tâche "%s".', 
                $subtask->getNomTache(), 
                $subtask->getParentTache()->getNomTache()
            ));
            $notification->setTache($subtask);
            $notification->setUser($recipient);
            $notification->setProjet($subtask->getProjet());

            $this->entityManager->persist($notification);
            $this->entityManager->flush();
        }
    }

    public function createNewActualiteNotification(Actualite $actualite, User $recipient): void
    {
        $notification = new Notification();
        $notification->setType('NEW_ACTUALITE');
        $notification->setMessage(sprintf('Nouvelle actualité ajoutée pour la tâche "%s".', 
            $actualite->getTache()->getNomTache()
        ));
        $notification->setTache($actualite->getTache());
        $notification->setActualite($actualite);
        $notification->setUser($recipient);
        $notification->setProjet($actualite->getTache()->getProjet());

        $this->entityManager->persist($notification);
        $this->entityManager->flush();
    }

    public function createNewChatMessageNotification(Tache $tache, User $recipient, string $chatMessage): void
    {
        $notification = new Notification();
        $notification->setType('NEW_CHAT_MESSAGE');
        $notification->setMessage(sprintf('Nouveau message dans le chat du projet "%s": %s', 
            $tache->getProjet()->getNom(), 
            substr($chatMessage, 0, 100)
        ));
        $notification->setTache($tache);
        $notification->setUser($recipient);
        $notification->setProjet($tache->getProjet());

        $this->entityManager->persist($notification);
        $this->entityManager->flush();
    }
}