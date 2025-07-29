<?php

namespace App\Service\Projet;

use App\Repository\Com\RendezVousRepository;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\UserRoleRepository;
use App\Repository\Projet\TacheRepository;

class RankService
{
    public function __construct(
        private TacheRepository $tacheRepository,
        private RendezVousRepository $rendezVousRepository,
        private UserRepository $userRepository,
        private DepartementRepository $departementRepository,
        private UserRoleRepository $userRoleRepository
    ) {
    }

    public function getUserRank(int $userId, \DateTime $startDate, \DateTime $endDate): string
    {
        // Calcul du taux de réalisation des tâches
        $totalTasks = $this->tacheRepository->countTasksByUserAndPeriod($userId, $startDate, $endDate);
        $completedTasks = $this->tacheRepository->countCompletedTasksByUserAndPeriod($userId, $startDate, $endDate);
        $taskCompletionRate = $totalTasks ? ($completedTasks / $totalTasks) * 100 : 0;

        // Calcul du taux de succès des rendez-vous
        $totalAppointments = $this->rendezVousRepository->countAppointmentsByUserAndPeriod($userId, $startDate, $endDate);
        $successfulAppointments = $this->rendezVousRepository->countSuccessfulAppointmentsByUserAndPeriod($userId, $startDate, $endDate);
        $appointmentSuccessRate = $totalAppointments ? ($successfulAppointments / $totalAppointments) * 100 : 0;

        // Score combiné (pondération : 70% tâches, 30% rendez-vous)
        $combinedScore = ($taskCompletionRate * 0.7) + ($appointmentSuccessRate * 0.3);

        // Nombre total d'utilisateurs actifs (type 42 pour personnels)
        $totalUsers = $this->userRepository->countUsersByType(42);
        $rankPosition = max(1, round((1 - ($combinedScore / 100)) * $totalUsers));

        return "$rankPosition/$totalUsers";
    }

    public function getDepartmentRank(int $departmentId, \DateTime $startDate, \DateTime $endDate): string
    {
        // Récupérer les IDs des utilisateurs du département
        $userIds = $this->getUserIdsByDepartment($departmentId);

        // Calculer le taux de réalisation du département
        $totalTasks = $this->tacheRepository->countTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $completedTasks = $this->tacheRepository->countCompletedTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $completionRate = $totalTasks ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

        // Récupérer tous les départements non supprimés et leurs taux de réalisation
        $departments = $this->departementRepository->findBy(['isDelete' => false]);
        $rankings = [];
        foreach ($departments as $dept) {
            $deptUserIds = $this->getUserIdsByDepartment($dept->getId());
            $deptTotalTasks = $this->tacheRepository->countTasksByDepartmentAndPeriod($deptUserIds, $startDate, $endDate);
            $deptCompletedTasks = $this->tacheRepository->countCompletedTasksByDepartmentAndPeriod($deptUserIds, $startDate, $endDate);
            $deptRate = $deptTotalTasks ? round(($deptCompletedTasks / $deptTotalTasks) * 100, 2) : 0;
            $rankings[$dept->getId()] = $deptRate;
        }

        // Trier les départements par taux de réalisation (décroissant)
        arsort($rankings);

        // Trouver la position du département demandé
        $rank = array_search($departmentId, array_keys($rankings)) + 1;

        // Compter le nombre total de départements non supprimés
        $totalActiveDepartments = $this->departementRepository->countByNotDeleted();

        return "$rank/$totalActiveDepartments";
    }

    private function getUserIdsByDepartment(int $departmentId): array
    {
        $userRoles = $this->userRoleRepository->findByDepartment($departmentId);
        return array_unique(array_map(fn($userRole) => $userRole->getUser()->getId(), $userRoles));
    }
}
?>