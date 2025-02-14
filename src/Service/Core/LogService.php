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

    public function getRecentLogs(int $limit = 100): array
    {
        return $this->logRepository->findRecentLogs($limit);
    }

    public function clearOldLogs(int $days = 30): int
    {
        return $this->logRepository->deleteOldLogs($days);
    }
}
