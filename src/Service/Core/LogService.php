<?php

namespace App\Service\Core;

use App\Repository\Core\LogActionRepository;
use Doctrine\ORM\EntityManagerInterface;

class LogService
{
    private LogActionRepository $logRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(LogActionRepository $logRepository, EntityManagerInterface $entityManager)
    {
        $this->logRepository = $logRepository;
        $this->entityManager = $entityManager;
    }



    /**
     * Retourne les logs récents, limités par un nombre spécifié.
     */
    public function getRecentLogs(int $limit = 100): array
    {
        return $this->logRepository->findRecentLogs($limit);
    }
    public function getlastRecentLogs(int $limit = 5): array
    {
        return $this->logRepository->findfiveRecentLogs($limit);
    }

    /**
     * Efface les logs plus anciens qu'un certain nombre de jours.
     */
    public function clearOldLogs(int $days = 30): int
    {
        return $this->logRepository->deleteOldLogs($days);
    }

    /**
     * Récupère l'entité complète en fonction de son nom et de son ID.
     */
    public function getEntityByNameAndId(?string $entityName, ?int $entityId)
    {
        // Si l'un des paramètres est null, on passe au suivant sans erreur
        if ($entityName === null || $entityId === null) {
            return null;
        }

        // Liste des namespaces possibles
        $possibleNamespaces = [
            "App\\Entity\\Acct",
            "App\\Entity\\Core",
            "App\\Entity\\Projet",
        ];

        // Vérifier si la classe existe dans les namespaces définis
        foreach ($possibleNamespaces as $namespace) {
            $fullClassName = $namespace . '\\' . $entityName;
            if (class_exists($fullClassName)) {
                $repository = $this->entityManager->getRepository($fullClassName);
                $entity = $repository->find($entityId);

                // Si l'entité existe, on la retourne, sinon on continue
                if ($entity !== null) {
                    return $entity;
                }
            }
        }

        // Si aucune entité trouvée, on retourne null plutôt qu'une erreur
        return null;
    }



    /**
     * Exemple de méthode pour obtenir les logs filtrés
     */
    public function getFilteredLogs(
        ?string $operationType,
        ?string $category,
        ?string $author,
        int $limit = 100,
        int $page = 1
    ) {
        return $this->logRepository->findFilteredLogs($operationType, $category, $author, $limit, $page);
    }
}

