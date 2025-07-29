<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Com\RendezVous;
use App\Entity\Forms\ValeurChamp;
use App\Entity\Projet\Tache;
use App\Repository\Core\DepartementRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Com\RendezVousRepository;
use App\Repository\Forms\ValeurChampRepository;
use App\Service\Projet\RankService;
use App\Service\Core\AccessCheckerService;
use App\Service\Core\LogService;
use App\Repository\Core\UserRepository;
use App\Service\Core\CrudService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Projet")]
class GetIndividualDashboardController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker,
        private TacheRepository $tacheRepository,
        private RendezVousRepository $rendezVousRepository,
        private ValeurChampRepository $valeurChampRepository,
        private UserRepository $userRepository,
        private DepartementRepository $departementRepository,
        private RankService $rankService
    ) {
    }

    #[Route('/dashboard/individual/{userId}', name: 'app_dashboard_individual', methods: ['GET'])]
    #[OA\Get(
        path: '/dashboard/individual/{userId}',
        summary: 'Récupère les données du dashboard individuel pour un utilisateur.',
        tags: ['Projet'],
        description: 'Récupère les données pour un dashboard individuel (tâches, taux de réalisation, sollicitations, rendez-vous, etc.) filtrées par période.',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, description: 'ID de l\'utilisateur.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'period_start', in: 'query', required: true, description: 'Date de début de la période (AAAA-MM-JJ).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'period_end', in: 'query', required: true, description: 'Date de fin de la période (AAAA-MM-JJ).', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Opération réussie.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom_utilisateur', type: 'string', example: 'Liliane Kenmogne'),
                        new OA\Property(property: 'taches_totales', type: 'integer', example: 42),
                        new OA\Property(property: 'taches_realisees', type: 'integer', example: 30),
                        new OA\Property(property: 'taux_realisation', type: 'number', example: 71),
                        new OA\Property(property: 'classement', type: 'string', example: '1/35'),
                        new OA\Property(
                            property: 'indicateurs',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'taux_realisation', type: 'number', example: 83),
                                new OA\Property(property: 'taches_en_retard', type: 'integer', example: 12),
                                new OA\Property(property: 'taches_en_perspective', type: 'integer', example: 18),
                                new OA\Property(property: 'rendez_vous', type: 'integer', example: 20),
                                new OA\Property(property: 'rendez_vous_reussis', type: 'integer', example: 15),
                                new OA\Property(property: 'taux_rdv_reussis', type: 'number', example: 75),
                                new OA\Property(property: 'budget_deplacement', type: 'integer', example: 30000),
                                new OA\Property(property: 'total_solicitations', type: 'integer', example: 15),
                                new OA\Property(property: 'solicitations_favorables', type: 'integer', example: 10),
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
            new OA\Response(response: 404, description: 'Erreur 404 : Utilisateur non trouvé.'),
            new OA\Response(response: 500, description: 'Erreur interne du serveur.')
        ]
    )]
    public function getIndividualDashboard(int $userId, Request $request): Response
    {
        $user = $this->userRepository->find($userId);

        if (!$user) {
            return new JsonResponse(['error' => 'Utilisateur non trouvé'], 404);
        }

        $periodStart = $request->query->get('period_start');
        $periodEnd = $request->query->get('period_end');

        if (!$this->isValidDate($periodStart) || !$this->isValidDate($periodEnd)) {
            return new JsonResponse(['error' => 'Format de date invalide'], 400);
        }

        $startDate = new \DateTime($periodStart);
        $endDate = new \DateTime($periodEnd);

        if ($user->getId() !== $userId) {
            return new JsonResponse(['error' => 'Utilisateur non trouvé ou accès non autorisé'], 404);
        }

        $data = $this->fetchIndividualDashboardData($userId, $startDate, $endDate);

        return new JsonResponse($data, 200);
    }

    private function isValidDate(string $date): bool
    {
        return \DateTime::createFromFormat('Y-m-d', $date) !== false;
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

    private function fetchIndividualDashboardData(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        $user = $this->userRepository->find($userId);
        $totalTasks = $this->tacheRepository->countTasksByUserAndPeriod($userId, $startDate, $endDate);
        $completedTasks = $this->tacheRepository->countCompletedTasksByUserAndPeriod($userId, $startDate, $endDate);
        $delayedTasks = $this->tacheRepository->countDelayedTasksByUserAndPeriod($userId, $startDate, $endDate);
        $perspectiveTasks = $this->tacheRepository->countPerspectiveTasksByUserAndPeriod($userId, $startDate, $endDate);
        $totalAppointments = $this->rendezVousRepository->countAppointmentsByUserAndPeriod($userId, $startDate, $endDate);
        $successfulAppointments = $this->rendezVousRepository->countSuccessfulAppointmentsByUserAndPeriod($userId, $startDate, $endDate);
        $travelBudget = $this->rendezVousRepository->getTotalMontantDepenseByUserAndPeriod($userId, $startDate, $endDate);
        $rank = $this->rankService->getUserRank($userId, $startDate, $endDate);
        $totalSolicitations = $this->valeurChampRepository->countSolicitationsByUserAndPeriod($userId, $startDate, $endDate);
        $favorableSolicitations = $this->valeurChampRepository->countFavorableSolicitationsByUserAndPeriod($userId, $startDate, $endDate);
        $solicitations = $this->valeurChampRepository->findSolicitationsByUserAndPeriod($userId, $startDate, $endDate);
        $appointments = $this->rendezVousRepository->findRendezVousByUserAndPeriod($userId, $startDate, $endDate);

        $compte = 42;
        return [
            'nom_utilisateur' => $user->getLastName(),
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
            ],
            'details' => [
                'taches_realisees' => $this->mapTaches(
                    $this->tacheRepository->findRealizedTasksByUserAndPeriod($userId, $startDate, $endDate)
                ),
                'taches_en_retard' => $this->mapTaches(
                    $this->tacheRepository->findDelayedTasksByUserAndPeriod($userId, $startDate, $endDate)
                ),
                'taches_en_perspective' => $this->mapTaches(
                    $this->tacheRepository->findPerspectiveTasksByUserAndPeriod($userId, $startDate, $endDate)
                ),
                'solicitations' => $this->mapSolicitations($solicitations),
                'rdv' => $this->mapAppointments($appointments),
            ],
        ];
    }
}