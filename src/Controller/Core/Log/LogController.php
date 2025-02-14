<?php

namespace App\Controller\Core\Log;

use App\Repository\Core\LogActionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/logs')]
class LogController extends AbstractController
{
    private LogActionRepository $logRepository;

    public function __construct(LogActionRepository $logRepository)
    {
        $this->logRepository = $logRepository;
    }

    #[Route('/', name: 'app_logs', methods: ['GET'])]
    public function getLogs(): JsonResponse
    {
        $logs = $this->logRepository->findRecentLogs(100);
        return $this->json($logs, Response::HTTP_OK);
    }

    #[Route('/clear', name: 'app_logs_clear', methods: ['DELETE'])]
    public function clearOldLogs(): JsonResponse
    {
        $deletedCount = $this->logRepository->deleteOldLogs(30);
        return $this->json(['message' => "$deletedCount logs supprimés"], Response::HTTP_OK);
    }
}
