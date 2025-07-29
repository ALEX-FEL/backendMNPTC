<?php

namespace App\Controller\Projet\Projet;

use App\Repository\Acct\EngagementRepository;
use App\Repository\Projet\ProgrammeRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class GetCompanyDashboardController extends AbstractController
{
    #[Route('/dashboard/company', name: 'get_company_dashboard', methods: ['GET'])]
    #[OA\Get(
        path: '/dashboard/company',
        summary: 'Récupère les données du tableau de bord de l\'entreprise',
        description: 'Retourne les indicateurs financiers et opérationnels pour une période donnée, incluant les programmes et projets. L\'année fiscale par défaut est l\'année en cours.',
        tags: ['Projet'],
        parameters: [
            new OA\Parameter(
                name: 'period_start',
                description: 'Date de début de la période (format YYYY-MM-DD). Par défaut, 1er janvier de l\'année en cours.',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', format: 'date', example: '2025-01-01')
            ),
            new OA\Parameter(
                name: 'period_end',
                description: 'Date de fin de la période (format YYYY-MM-DD). Par défaut, 31 décembre de l\'année en cours.',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', format: 'date', example: '2025-12-31')
            ),
            new OA\Parameter(
                name: 'annee_fiscale',
                description: 'Année fiscale pour filtrer les données (entier). Par défaut, l\'année en cours.',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 2025)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Données du tableau de bord récupérées avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'indicateurs',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'programation_paiement', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'creance', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'marge', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'montant_projets', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'chiffre_affaire_mensuel', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'durees_previsionnelles_projets', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'statistiques_projets_annuels', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'taux_cout', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(
                                    property: 'programmes',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'nom_programme', type: 'string', example: 'Programme A'),
                                            new OA\Property(property: 'superviseur', type: 'string', nullable: true, example: 'Jean Dupont'),
                                            new OA\Property(property: 'taches_totales', type: 'integer', example: 50),
                                            new OA\Property(property: 'taches_realisees', type: 'integer', example: 40),
                                            new OA\Property(property: 'taches_en_retard', type: 'integer', example: 5),
                                            new OA\Property(property: 'montant_engage', type: 'number', format: 'float', example: 100000.00),
                                            new OA\Property(property: 'ca', type: 'number', format: 'float', example: 90000.00),
                                            new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-01T00:00:00+00:00'),
                                            new OA\Property(property: 'taux_consommation_budget', type: 'number', format: 'float', example: 75.50),
                                            new OA\Property(property: 'taux_realisation_taches', type: 'number', format: 'float', example: 80.00),
                                            new OA\Property(property: 'taux_retard', type: 'number', format: 'float', example: 10.00),
                                            new OA\Property(property: 'nombre_projets', type: 'integer', example: 10)
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'projets',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'nom_projet', type: 'string', example: 'Projet X'),
                                            new OA\Property(property: 'gestionnaire', type: 'string', nullable: true, example: 'Marie Martin'),
                                            new OA\Property(property: 'superviseur', type: 'string', nullable: true, example: 'Jean Dupont'),
                                            new OA\Property(property: 'taches_totales', type: 'integer', example: 20),
                                            new OA\Property(property: 'taches_realisees', type: 'integer', example: 15),
                                            new OA\Property(property: 'taches_en_retard', type: 'integer', example: 2),
                                            new OA\Property(property: 'montant_engage', type: 'number', format: 'float', example: 50000.00),
                                            new OA\Property(property: 'ca', type: 'number', format: 'float', example: 45000.00),
                                            new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-01T00:00:00+00:00'),
                                            new OA\Property(property: 'taux_consommation_budget', type: 'number', format: 'float', example: 60.00),
                                            new OA\Property(property: 'taux_realisation_taches', type: 'number', format: 'float', example: 75.00),
                                            new OA\Property(property: 'taux_retard', type: 'number', format: 'float', example: 10.00)
                                        ]
                                    )
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Requête invalide (par exemple, format de date incorrect)',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Format de date invalide')
                    ]
                )
            )
        ]
    )]
    public function __invoke(
        Request $request,
        EngagementRepository $engagementRepository,
        ProjetRepository $projetRepository,
        ProgrammeRepository $programmeRepository,
        TacheRepository $tacheRepository
    ): JsonResponse {
        // Récupérer les paramètres de la requête
        $periodStart = $request->query->get('period_start');
        $periodEnd = $request->query->get('period_end');
        $anneeFiscale = $request->query->getInt('annee_fiscale');

        // Définir la période et l'année fiscale par défaut (année en cours)
        $currentYear = (int) date('Y');
        if (!$periodStart) {
            $periodStart = new \DateTimeImmutable("$currentYear-01-01 00:00:00");
        } else {
            try {
                $periodStart = new \DateTimeImmutable($periodStart);
            } catch (\Exception $e) {
                return new JsonResponse(['error' => 'Format de date invalide pour period_start'], Response::HTTP_BAD_REQUEST);
            }
        }
        if (!$periodEnd) {
            $periodEnd = new \DateTimeImmutable("$currentYear-12-31 23:59:59");
        } else {
            try {
                $periodEnd = new \DateTimeImmutable($periodEnd);
            } catch (\Exception $e) {
                return new JsonResponse(['error' => 'Format de date invalide pour period_end'], Response::HTTP_BAD_REQUEST);
            }
        }
        if (!$anneeFiscale) {
            $anneeFiscale = $currentYear;
        } elseif ($anneeFiscale < 2000) {
            return new JsonResponse(['error' => 'L\'année fiscale doit être supérieure ou égale à 2000'], Response::HTTP_BAD_REQUEST);
        }

        // Récupérer les données
        $programationPaiement = $engagementRepository->getProgrammationPaiementsByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $creance = $engagementRepository->getCreanceByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $marge = $engagementRepository->getMargeByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $montantProjets = $projetRepository->findMontantProjetByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $chiffreAffaireMensuel = $engagementRepository->getChiffreAffaireMensuelByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $chiffreAffaire = $engagementRepository->getCumulChiffreAffaireByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $dureesPrevisionnelles = $projetRepository->getDureesPrevisionnellesProjetsByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $statistiquesProjets = $projetRepository->getStatistiquesProjetsByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $tauxCout = $engagementRepository->findTauxCoutByPeriod($periodStart, $periodEnd, $anneeFiscale);
        $totalEngagement = $engagementRepository->getTotalMntTtcfordashbord($periodStart, $periodEnd);
        $cap = $engagementRepository->getCreanceProduction( $periodStart, $periodEnd, $anneeFiscale);
        if($chiffreAffaire == 0){
            $tp = 0;
        }else{
            $tp = round(($chiffreAffaire / 1200000000)*100, 2);
        }
        // Récupérer les programmes
        $programmes = $programmeRepository->findProgrammesForDashboard($periodStart, $periodEnd, $anneeFiscale);
        $programmesData = [];
        foreach ($programmes as $programme) {
            $programmesData[] = [
                'nom_programme' => $programme['nomProgramme'],
                'superviseur' => $programme['superviseur'] ?? null,
                'taches_totales' => $tacheRepository->countTasksByProgramme($programme['id'], $periodStart, $periodEnd),
                'taches_realisees' => $tacheRepository->countCompletedTasksByProgramme($programme['id'], $periodStart, $periodEnd),
                'taches_en_retard' => $tacheRepository->countDelayedTasksByProgramme($programme['id'], $periodStart, $periodEnd),
                'montant_engage' => $engagementRepository->getTotalMntTtcByProgramme($programme['id'], $periodStart, $periodEnd),
                'ca' => $engagementRepository->getCreanceByProgramme($programme['id'], $periodStart, $periodEnd),
                'created_at' => $programme['createdAt']?->format('c'),
                'taux_consommation_budget' => $programme['budget'] > 0
                    ? round(($engagementRepository->getTotalMntTtcByProgramme($programme['id'], $periodStart, $periodEnd) / $programme['budget']) * 100, 2)
                    : 0.0,
                'taux_realisation_taches' => $tacheRepository->countTasksByProgramme($programme['id'], $periodStart, $periodEnd) > 0
                    ? round(($tacheRepository->countCompletedTasksByProgramme($programme['id'], $periodStart, $periodEnd) / $tacheRepository->countTasksByProgramme($programme['id'], $periodStart, $periodEnd)) * 100, 2)
                    : 0.0,
                'taux_retard' => $tacheRepository->countTasksByProgramme($programme['id'], $periodStart, $periodEnd) > 0
                    ? round(($tacheRepository->countDelayedTasksByProgramme($programme['id'], $periodStart, $periodEnd) / $tacheRepository->countTasksByProgramme($programme['id'], $periodStart, $periodEnd)) * 100, 2)
                    : 0.0,
                'nombre_projets' => $projetRepository->countProjetsByProgramme($programme['id'], $periodStart, $periodEnd),
            ];
        }

        // Récupérer les projets
        $projets = $projetRepository->findProjetsForDashboard($periodStart, $periodEnd, $anneeFiscale);
        $projetsData = [];
        foreach ($projets as $projet) {
            $projetsData[] = [
                'nom_projet' => $projet['name'],
                'gestionnaire' => $projet['gestionnaire'] ?? null,
                'superviseur' => $projet['superviseur'] ?? null,
                'taches_totales' => $tacheRepository->countTasksByProjet($projet['id'], $periodStart, $periodEnd),
                'taches_realisees' => $tacheRepository->countCompletedTasksByProjet($projet['id'], $periodStart, $periodEnd),
                'taches_en_retard' => $tacheRepository->countDelayedTasksByProjet($projet['id'], $periodStart, $periodEnd),
                'montant_engage' => $engagementRepository->getTotalMntTtcByProjet($projet['id'], $periodStart, $periodEnd),
                'ca' => $engagementRepository->getCreanceByProjet($projet['id'], $periodStart, $periodEnd),
                'created_at' => $projet['createdAt']?->format('c'),
                'taux_consommation_budget' => $projet['budgetObjectif'] > 0
                    ? round(($engagementRepository->getTotalMntTtcByProjet($projet['id'], $periodStart, $periodEnd) / $projet['budgetObjectif']) * 100, 2)
                    : 0.0,
                'taux_realisation_taches' => $tacheRepository->countTasksByProjet($projet['id'], $periodStart, $periodEnd) > 0
                    ? round(($tacheRepository->countCompletedTasksByProjet($projet['id'], $periodStart, $periodEnd) / $tacheRepository->countTasksByProjet($projet['id'], $periodStart, $periodEnd)) * 100, 2)
                    : 0.0,
                'taux_retard' => $tacheRepository->countTasksByProjet($projet['id'], $periodStart, $periodEnd) > 0
                    ? round(($tacheRepository->countDelayedTasksByProjet($projet['id'], $periodStart, $periodEnd) / $tacheRepository->countTasksByProjet($projet['id'], $periodStart, $periodEnd)) * 100, 2)
                    : 0.0,
            ];
        }

        return new JsonResponse([
            'indicateurs' => [
                'programation_paiement' => $programationPaiement,
                'creance' => $creance,
                'chiffre_affaire' => $chiffreAffaire,
                'marge' => $marge,
                'pca' => "1200000000",
                'tp' => $tp,
                'total_engagement' => $totalEngagement,
                'montant_projets' => $montantProjets,
                'chiffre_affaire_mensuel' => $chiffreAffaireMensuel,
                'durees_previsionnelles_projets' => $dureesPrevisionnelles,
                'statistiques_projets_annuels' => $statistiquesProjets,
                'taux_cout' => $tauxCout,
                'programmes' => $programmesData,
                'projets' => $projetsData,
            ],
        ], Response::HTTP_OK);
    }
}