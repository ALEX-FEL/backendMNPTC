<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Com\RendezVous;
use App\Entity\Core\Departement;
use App\Entity\Forms\ValeurChamp;
use App\Entity\Projet\Tache;
use App\Repository\Com\RendezVousRepository;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\UserRoleRepository;
use App\Repository\Forms\ValeurChampRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Service\Core\AccessCheckerService;
use App\Service\Projet\RankService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Projet")]
class GetDepartmentDashboardController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker,
        private TacheRepository $tacheRepository,
        private RendezVousRepository $rendezVousRepository,
        private ValeurChampRepository $valeurChampRepository,
        private DepartementRepository $departementRepository,
        private UserRoleRepository $userRoleRepository,
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
        private RankService $rankService
    ) {
    }

    #[Route('/dashboard/department/{departmentId}', name: 'app_dashboard_department', methods: ['GET'])]
    #[OA\Get(
        path: '/dashboard/department/{departmentId}',
        summary: 'Récupère les données du dashboard pour un département.',
        tags: ['Projet'],
        description: 'Récupère les données agrégées pour un dashboard départemental (tâches, taux de réalisation, sollicitations, rendez-vous, etc.) filtrées par période.',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'departmentId',
                in: 'path',
                required: true,
                description: 'ID du département.',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'period_start',
                in: 'query',
                required: true,
                description: 'Date de début de la période (AAAA-MM-JJ).',
                schema: new OA\Schema(type: 'string', format: 'date')
            ),
            new OA\Parameter(
                name: 'period_end',
                in: 'query',
                required: true,
                description: 'Date de fin de la période (AAAA-MM-JJ).',
                schema: new OA\Schema(type: 'string', format: 'date')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Opération réussie.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom_departement', type: 'string', example: 'Ressources Humaines'),
                        new OA\Property(property: 'taches_totales', type: 'integer', example: 100),
                        new OA\Property(property: 'taches_realisees', type: 'integer', example: 70),
                        new OA\Property(property: 'taux_realisation', type: 'number', example: 70),
                        new OA\Property(property: 'classement', type: 'string', example: '2/10'),
                        new OA\Property(
                            property: 'indicateurs',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'taux_realisation', type: 'number', example: 70),
                                new OA\Property(property: 'taches_en_retard', type: 'integer', example: 20),
                                new OA\Property(property: 'taches_en_perspective', type: 'integer', example: 10),
                                new OA\Property(property: 'rendez_vous', type: 'integer', example: 50),
                                new OA\Property(property: 'rendez_vous_reussis', type: 'integer', example: 40),
                                new OA\Property(property: 'taux_rdv_reussis', type: 'number', example: 80),
                                new OA\Property(property: 'budget_deplacement', type: 'integer', example: 150000),
                                new OA\Property(property: 'total_solicitations', type: 'integer', example: 30),
                                new OA\Property(property: 'solicitations_favorables', type: 'integer', example: 25),
                            ]
                        ),
                        new OA\Property(
                            property: 'details',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'taches_realisees', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'taches_en_retard', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'taches_en_perspective', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(
                                    property: 'solicitations',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'submissionId', type: 'string', example: 'SUB123'),
                                            new OA\Property(property: 'formulaire', type: 'string', example: 'Formulaire de demande'),
                                            new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-06-19T10:35:00'),
                                            new OA\Property(
                                                property: 'champs',
                                                type: 'array',
                                                items: new OA\Items(
                                                    type: 'object',
                                                    properties: [
                                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                                        new OA\Property(property: 'champ', type: 'string', example: 'Description'),
                                                        new OA\Property(property: 'valeur', type: 'string', example: 'Demande de matériel'),
                                                        new OA\Property(
                                                            property: 'avis',
                                                            type: 'array',
                                                            items: new OA\Items(
                                                                type: 'object',
                                                                properties: [
                                                                    new OA\Property(property: 'personnel', type: 'string', example: 'John Doe'),
                                                                    new OA\Property(property: 'avis', type: 'string', example: 'Favorable'),
                                                                    new OA\Property(property: 'commentaire', type: 'string', example: 'Approuvé'),
                                                                ]
                                                            )
                                                        ),
                                                    ]
                                                )
                                            ),
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'rdv',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-06-19T09:00:00'),
                                            new OA\Property(property: 'statut', type: 'string', example: 'Oui'),
                                            new OA\Property(property: 'montantDepense', type: 'integer', example: 5000),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Erreur 400 : Paramètres invalides.'),
            new OA\Response(response: 401, description: 'Erreur 401 : Accès non autorisé.'),
            new OA\Response(response: 404, description: 'Erreur 404 : Département non trouvé.'),
            new OA\Response(response: 500, description: 'Erreur interne du serveur.')
        ]
    )]
    public function getDepartmentDashboard(int $departmentId, Request $request): Response
    {
        $department = $this->departementRepository->find($departmentId);

        if (!$department) {
            return new JsonResponse(['error' => 'Département non trouvé'], 404);
        }

        $periodStart = $request->query->get('period_start');
        $periodEnd = $request->query->get('period_end');

        if (!$this->isValidDate($periodStart) || !$this->isValidDate($periodEnd)) {
            return new JsonResponse(['error' => 'Format de date invalide'], 400);
        }

        $startDate = new \DateTime($periodStart);
        $endDate = new \DateTime($periodEnd);

        // Vérifier les permissions (à ajuster selon AccessCheckerService)
        // if (!$this->accessChecker->isGranted('VIEW_DEPARTMENT_DASHBOARD', $department)) {
        //     return new JsonResponse(['error' => 'Accès non autorisé'], 401);
        // }

        $data = $this->fetchDepartmentDashboardData($departmentId, $startDate, $endDate);

        return new JsonResponse($data, 200);
    }

    private function isValidDate(string $date): bool
    {
        return \DateTime::createFromFormat('Y-m-d', $date) !== false;
    }

    private function mapProjets(array $projets, array $userIds, \DateTime $startDate, \DateTime $endDate): array
{
    return array_map(function ($projet) use ($userIds, $startDate, $endDate) {
        $livrables = $projet->getLivrables(); // ou via une méthode repository
        $taches = $projet->getTaches(); // ou $this->tacheRepository->findByProjet($projet)
        $tachesArray = $taches->toArray();

        $tachesRealisees = array_filter($tachesArray, fn($t) => in_array($t->getStatut(), ['Archive', 'Terminé', 'Fait']) && $t->getDelete() == 0);

        $tachesRealiseesPeriode = array_filter($tachesRealisees, function ($t) use ($startDate, $endDate) {
            return $t->getDateFin() >= $startDate && $t->getDateFin() <= $endDate && $t->getDelete() == 0;
        });

        $tachesEnRetard = array_filter($tachesArray, function ($t) use ($endDate) {
            return $t->getDateFin() < $endDate && $t->getDelete() == 0 && $t->getIsArchive() == 0 && !in_array($t->getStatut(), ['Archive', 'Terminé', 'Fait']);
        });

        $budgetPrevu = $projet->getBudgetObjectif() ?? 0;
        $montantEngage = 0;

        foreach ($projet->getEngagements() as $engagement) {
            $montantEngage += $engagement->getMntHt() ?? 0;
        }
        $tauxBudget = $budgetPrevu ? round(($montantEngage / $budgetPrevu) * 100) : 0;
        $tauxRealisation = count($taches) ? round((count($tachesRealisees) / count($taches)) * 100) : 0;
        $tauxRetard = count($taches) ? round((count($tachesEnRetard) / count($taches)) * 100) : 0;

        return [
            'nom_projet' => $projet->getName(),
            'superviseur' => $projet->getSuperviseur()?->getLastName(),
            'gestionnaire' => $projet->getGestionnaire()?->getLastName(),
            'nb_livrables' => count($livrables),
            'nb_taches' => count($taches),
            'nb_taches_realisees' => count($tachesRealisees),
            'nb_taches_realisees_periode' => count($tachesRealiseesPeriode),
            'nb_taches_en_retard' => count($tachesEnRetard),
            'budget_prevu' => $budgetPrevu,
            'montant_projet' => $projet->getMontant() ?? 0,
            'montant_engage' => $montantEngage,
            'taux_budget' => $tauxBudget,
            'taux_realisation' => $tauxRealisation,
            'taux_retard' => $tauxRetard,
            'created_at' => $projet->getCreatedAt()?->format('Y-m-d'),
        ];
    }, $projets);
}

    private function fetchDepartmentDashboardData(int $departmentId, \DateTime $startDate, \DateTime $endDate): array
    {
        $department = $this->departementRepository->find($departmentId);
        $userIds = $this->getUserIdsByDepartment($departmentId);

        $totalTasks = $this->tacheRepository->countTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $completedTasks = $this->tacheRepository->countCompletedTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $delayedTasks = $this->tacheRepository->countDelayedTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $perspectiveTasks = $this->tacheRepository->countPerspectiveTasksByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $totalAppointments = $this->rendezVousRepository->countAppointmentsByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $successfulAppointments = $this->rendezVousRepository->countSuccessfulAppointmentsByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $travelBudget = $this->rendezVousRepository->getTotalMontantDepenseByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $rank = $this->rankService->getDepartmentRank($departmentId, $startDate, $endDate);
        $totalSolicitations = $this->valeurChampRepository->countSolicitationsByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $favorableSolicitations = $this->valeurChampRepository->countFavorableSolicitationsByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $solicitations = $this->valeurChampRepository->findSolicitationsByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $appointments = $this->rendezVousRepository->findRendezVousByDepartmentAndPeriod($userIds, $startDate, $endDate);
        $projets = $this->projetRepository->findByGestionnaires($userIds);
        $mappedProjets = $this->mapProjets($projets, $userIds, $startDate, $endDate);

        return [
            'nom_departement' => $department->getNameDepartement(),
            'taches_totales' => $totalTasks,
            'taches_realisees' => $completedTasks,
            'taux_realisation' => $totalTasks ? round(($completedTasks / $totalTasks) * 100) : 0,
            'classement' => $rank,
            
            'indicateurs' => [
                'taux_realisation' => $totalTasks ? round(($completedTasks / $totalTasks) * 100) : 0,
                'taches_en_retard' => $delayedTasks,
                'taches_en_perspective' => $perspectiveTasks,
                'rendez_vous' => $totalAppointments,
                'rendez_vous_reussis' => $successfulAppointments,
                'taux_rdv_reussis' => $totalAppointments ? round(($successfulAppointments / $totalAppointments) * 100) : 0,
                'budget_deplacement' => $travelBudget,
                'total_solicitations' => $totalSolicitations,
                'solicitations_favorables' => $favorableSolicitations,
                'projets' => $mappedProjets,
            ],
            'details' => [
                'taches_realisees' => $this->mapTaches(
                    $this->tacheRepository->findRealizedTasksByDepartmentAndPeriod($userIds, $startDate, $endDate)
                ),
                'taches_en_retard' => $this->mapTaches(
                    $this->tacheRepository->findDelayedTasksByDepartmentAndPeriod($userIds, $startDate, $endDate)
                ),
                'taches_en_perspective' => $this->mapTaches(
                    $this->tacheRepository->findPerspectiveTasksByDepartmentAndPeriod($userIds, $startDate, $endDate)
                ),
                'solicitations' => $this->mapSolicitations($solicitations),
                'rdv' => $this->mapAppointments($appointments),
            ],
        ];
    }

    private function getUserIdsByDepartment(int $departmentId): array
    {
        $userRoles = $this->userRoleRepository->findByDepartment($departmentId);
        return array_unique(array_map(fn($userRole) => $userRole->getUser()->getId(), $userRoles));
    }

    private function mapTaches(array $taches): array
    {
        return array_map(function (Tache $t) {
            return [
                'nomTache' => $t->getNomTache(),
                'nomProjet' => $t->getProjet()?->getName(),
                'echeance' => [
                    'dateDebut' => $t->getDateDebut()?->format('Y-m-d'),
                    'dateFin' => $t->getDateFin()?->format('Y-m-d'),
                ],
                'statut' => $t->getStatut(),
                'actualite' => ($last = $t->getActualites()
                    ->filter(fn($a) => $a->getTypeOperation() === 'Actualités' && !$a->isDelete())
                    ->last()) ? $last->getName() : null,
                'difficulte' => ($last = $t->getActualites()
                    ->filter(fn($a) => $a->getTypeOperation() === 'Difficultés Rencontrées' && !$a->isDelete())
                    ->last()) ? $last->getName() : null,
                'justificatifAchevement' => $t->getJustificatifAchevement(),
                'createdAt' => $t->getCreatedAt()?->format('Y-m-d H:i'),
                'responsable' => $t->getResponsable()?->getLastName(),
            ];
        }, $taches);
    }

    private function mapSolicitations(array $solicitations): array
    {
        $grouped = [];
        foreach ($solicitations as $s) {
            // Exclure les soumissions supprimées (si isDelete existe)
            if (method_exists($s, 'isDelete') && $s->isDelete()) {
                continue;
            }
    
            $submissionId = $s->getSubmissionId();
            if (!isset($grouped[$submissionId])) {
                $allAvis = $s->getAvis() ?? [];
                $grouped[$submissionId] = [
                    'submissionId' => $submissionId,
                    'formulaire' => $s->getFormulaire()?->getNom() ?? 'N/A',
                    'Personnel' => $s->getSoumissionnaire()?->getLastName() ?? 'N/A',
                    'createdAt' => $s->getCreatedAt()?->format('Y-m-d H:i:s'),
                    'champs' => [],
                    'avis' => array_filter($allAvis, fn($entry) => ($entry['type'] ?? 'Avis') === 'Avis'),
                    'decisions' => array_filter($allAvis, fn($entry) => ($entry['type'] ?? 'Avis') === 'Decision')
                ];
            }
    
            // Ajouter le champ avec le nouveau format { label, valeur }
            $label = $s->getChampFormulaire()?->getLabel() ?? 'Champ inconnu';
            $valeur = $s->getValeur();
            
            // Gérer les valeurs non scalaires
            if (!is_scalar($valeur) && $valeur !== null) {
                try {
                    $valeur = json_encode($valeur, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    $valeur = '';
                }
            }
            $valeur = (string) ($valeur ?? '');
    
            $grouped[$submissionId]['champs'][] = [
                'label' => $label,
                'valeur' => $valeur
            ];
        }

        // Supprimer les doublons dans champs basés sur label
        foreach ($grouped as &$submission) {
            $uniqueChamps = [];
            $seenLabels = [];
            foreach ($submission['champs'] as $champ) {
                if (!in_array($champ['label'], $seenLabels)) {
                    $uniqueChamps[] = $champ;
                    $seenLabels[] = $champ['label'];
                }
            }
            $submission['champs'] = $uniqueChamps;
        }
    
        return array_values($grouped);
    }

    private function mapAppointments(array $appointments): array
    {
        return array_map(function (RendezVous $a) {
            return [
                'id' => $a->getId(),
                'dateDebut' => $a->getDateDebut()?->format('Y-m-d H:i:s'),
                'statut' => $a->getStatut(),
                'projet' => $a->getProjet()->getName(),
                'personne_rencontre' => $a->getPersonneRencontre(),
                'objectif' => $a->getObjectifSpecifique(),
                'montantDepense' => $a->getMontantDepense(),
            ];
        }, $appointments);
    }



    
    #[Route('/dashboard/infos', name: 'app_dashboard_infod_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/dashboard/infos',
        summary: 'Retrieves department and personnel data.',
        tags: ['Projet'],
        description: "Retrieves department and personnel data.",
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'Departement',
                            type: 'array',
                            items: new OA\Items(type: 'object') // Tu peux détailler ici si tu connais la structure
                        ),
                        new OA\Property(
                            property: 'Personnel',
                            type: 'array',
                            items: new OA\Items(type: 'object')
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): JsonResponse
    {
        $compte = 42;

        $data = [
            'Departement' => $this->departementRepository->findAllDepartement(),
            'Projet' => $this->projetRepository->findAllProjet2(),
            'Personnel' => $this->userRepository->finduserByType($compte),
        ];

        return new JsonResponse($data);
    }
}
