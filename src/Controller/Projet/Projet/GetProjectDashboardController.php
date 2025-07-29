<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Com\RendezVous;
use App\Entity\Forms\ValeurChamp;
use App\Entity\Projet\Livrable;
use App\Entity\Projet\Projet;
use App\Entity\Projet\Tache;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Com\RendezVousRepository;
use App\Repository\Forms\ValeurChampRepository;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Projet")]
class GetProjectDashboardController extends AbstractController
{
    public function __construct(
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
        private LivrableRepository $livrableRepository,
        private EngagementRepository $engagementRepository,
        private RendezVousRepository $rendezVousRepository,
        private ValeurChampRepository $valeurChampRepository,
        private LoggerInterface $logger
    ) {
    }

    #[Route('/dashboard/project/{projectId}', name: 'app_dashboard_project', methods: ['GET'])]
    #[OA\Get(
        path: '/dashboard/project/{projectId}',
        summary: 'Récupère les données du dashboard pour un projet.',
        tags: ['Projet'],
        description: 'Récupère les données pour un dashboard de projet (tâches, livrables, engagements, rendez-vous, sollicitations) filtrées par période.',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, description: 'ID du projet.', schema: new OA\Schema(type: 'integer')),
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
                        new OA\Property(property: 'nom_projet', type: 'string', example: 'Projet X'),
                        new OA\Property(property: 'taches_totales', type: 'integer', example: 50),
                        new OA\Property(property: 'taches_realisees', type: 'integer', example: 30),
                        new OA\Property(property: 'taux_realisation', type: 'number', example: 60),
                        new OA\Property(
                            property: 'indicateurs',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'taux_realisation', type: 'number', example: 60),
                                new OA\Property(property: 'taches_en_retard', type: 'integer', example: 10),
                                new OA\Property(property: 'taches_en_perspective', type: 'integer', example: 15),
                                new OA\Property(property: 'rendez_vous', type: 'integer', example: 20),
                                new OA\Property(property: 'rendez_vous_reussis', type: 'integer', example: 15),
                                new OA\Property(property: 'taux_rdv_reussis', type: 'number', example: 75),
                                new OA\Property(property: 'budget_deplacement', type: 'integer', example: 30000),
                                new OA\Property(property: 'total_solicitations', type: 'integer', example: 25),
                                new OA\Property(property: 'solicitations_favorables', type: 'integer', example: 15),
                                new OA\Property(property: 'mnt_ttc_total', type: 'integer', example: 100000),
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
                                                        new OA\Property(property: 'label', type: 'string', example: 'Description'),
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
                                            new OA\Property(property: 'personne_rencontre', type: 'string', example: 'Client X'),
                                            new OA\Property(property: 'objectif', type: 'string', example: 'Discussion projet'),
                                            new OA\Property(property: 'montantDepense', type: 'integer', example: 5000),
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'livrables',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'nomLivrable', type: 'string', example: 'Livrable 1'),
                                            new OA\Property(property: 'taches_totales', type: 'integer', example: 10),
                                            new OA\Property(property: 'taches_realisees', type: 'integer', example: 7),
                                            new OA\Property(property: 'taux_avancement', type: 'number', example: 70),
                                            new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2025-06-01'),
                                            new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2025-06-30'),
                                            new OA\Property(property: 'responsable', type: 'string', example: 'Jane Doe'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Paramètres invalides.'),
            new OA\Response(response: 404, description: 'Projet non trouvé.'),
            new OA\Response(response: 500, description: 'Erreur interne.')
        ]
    )]
    public function getProjectDashboard(int $projectId, Request $request): JsonResponse
    {
        $projet = $this->projetRepository->find($projectId);

        if (!$projet) {
            return new JsonResponse(['error' => 'Projet non trouvé'], 404);
        }

        $periodStart = $request->query->get('period_start');
        $periodEnd = $request->query->get('period_end');

        if (!$this->isValidDate($periodStart) || !$this->isValidDate($periodEnd)) {
            return new JsonResponse(['error' => 'Format de date invalide'], 400);
        }

        $startDate = new \DateTime($periodStart);
        $endDate = new \DateTime($periodEnd);

        $data = $this->fetchProjectDashboardData($projectId, $startDate, $endDate);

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
                'echeance' => [
                    'dateDebut' => $t->getDateDebut()?->format('Y-m-d'),
                    'dateFin' => $t->getDateFin()?->format('Y-m-d'),
                ],
                'statut' => $t->getStatut() === 'Archive' ? 'Terminé' : $t->getStatut(),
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
            if ($s->isDelete()) {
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

            $label = $s->getChampFormulaire()?->getLabel() ?? 'Champ inconnu';
            $valeur = $s->getValeur();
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
                'personne_rencontre' => $a->getPersonneRencontre(),
                'objectif' => $a->getObjectifSpecifique(),
                'montantDepense' => $a->getMontantDepense(),
            ];
        }, $appointments);
    }

    private function mapLivrables(array $livrables, int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        return array_map(function (Livrable $l) use ($projectId, $startDate, $endDate) {
            $totalTasks = $this->tacheRepository->countTasksByLivrableAndPeriod($l->getId(), $startDate, $endDate);
            $completedTasks = $this->tacheRepository->countCompletedTasksByLivrableAndPeriod($l->getId(), $startDate, $endDate);
            return [
                'nomLivrable' => $l->getNomLivrable(),
                'taches_totales' => $totalTasks,
                'taches_realisees' => $completedTasks,
                'taux_avancement' => $totalTasks ? round(($completedTasks / $totalTasks) * 100) : 0,
                'dateDebut' => $l->getDateDebut()?->format('Y-m-d'),
                'dateFin' => $l->getDateFin()?->format('Y-m-d'),
                'responsable' => $l->getResponsable()?->getLastName(),
            ];
        }, $livrables);
    }

    private function fetchProjectDashboardData(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        try {
            $projet = $this->projetRepository->find($projectId);
            $totalTasks = $this->tacheRepository->countTasksByProjectAndPeriod($projectId, $startDate, $endDate);
            $completedTasks = $this->tacheRepository->countCompletedTasksByProjectAndPeriod($projectId, $startDate, $endDate);
            $delayedTasks = $this->tacheRepository->countDelayedTasksByProjectAndPeriod($projectId, $startDate, $endDate);
            $perspectiveTasks = $this->tacheRepository->countPerspectiveTasksByProjectAndPeriod($projectId, $startDate, $endDate);
            $totalAppointments = $this->rendezVousRepository->countAppointmentsByProjectAndPeriod($projectId, $startDate, $endDate);
            $successfulAppointments = $this->rendezVousRepository->countSuccessfulAppointmentsByProjectAndPeriod($projectId, $startDate, $endDate);
            $travelBudget = $this->rendezVousRepository->getTotalMontantDepenseByProjectAndPeriod($projectId, $startDate, $endDate);
            $totalSolicitations = $this->valeurChampRepository->countSolicitationsByProjectAndPeriod($projectId, $startDate, $endDate);
            $favorableSolicitations = $this->valeurChampRepository->countFavorableSolicitationsByProjectAndPeriod($projectId, $startDate, $endDate);
            $mntTtcTotal = $this->engagementRepository->getTotalMntTtcByProjectAndPeriod($projectId, $startDate, $endDate);
            $solicitations = $this->valeurChampRepository->findSolicitationsByProjectAndPeriod($projectId, $startDate, $endDate);
            $appointments = $this->rendezVousRepository->findRendezVousByProjectAndPeriod($projectId, $startDate, $endDate);
            $livrables = $this->livrableRepository->findLivrablesByProjectAndPeriod($projectId, $startDate, $endDate);

            return [
                'nom_projet' => $projet->getName(),
                'taches_totales' => $totalTasks,
                'taches_realisees' => $completedTasks,
                'taux_realisation' => $totalTasks ? round(($completedTasks / $totalTasks) * 100) : 0,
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
                    'mnt_ttc_total' => $mntTtcTotal,
                ],
                'details' => [
                    'taches_realisees' => $this->mapTaches(
                        $this->tacheRepository->findRealizedTasksByProjectAndPeriod($projectId, $startDate, $endDate)
                    ),
                    'taches_en_retard' => $this->mapTaches(
                        $this->tacheRepository->findDelayedTasksByProjectAndPeriod($projectId, $startDate, $endDate)
                    ),
                    'taches_en_perspective' => $this->mapTaches(
                        $this->tacheRepository->findPerspectiveTasksByProjectAndPeriod($projectId, $startDate, $endDate)
                    ),
                    'archive' => $this->mapTaches(
                        $this->tacheRepository->findArchiveByProjectAndPeriod($projectId, $startDate, $endDate)
                    ),
                    'solicitations' => $this->mapSolicitations($solicitations),
                    'rdv' => $this->mapAppointments($appointments),
                    'livrables' => $this->mapLivrables($livrables, $projectId, $startDate, $endDate),
                ],
            ];
        } catch (\Exception $e) {
            $this->logger->error('Erreur dans fetchProjectDashboardData', [
                'projectId' => $projectId,
                'error' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return [];
        }
    }
}