<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class GetTacheController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
    ) {
    }


    #[Route('/projet/tache/by/responsable', name: 'app_projet_tache_by_responsable', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/by/responsable',
        summary: 'Retrieves All tache by Responsable.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'responsable',
                in: 'query',
                required: true,
                description: 'Filter by the responsable.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                    new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Tache::class, $request, ['search']);
        $data = $this->tacheRepository->findAllTachebyUser($request);


        return $this->json($data, 200, [], ['groups' => ['GetCollection:Tache']]);
    }


    #[Route('/projet/tache/by/responsable_for_chef', name: 'app_projet_tache_by_responsable_for_chef', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/by/responsable_for_chef',
        summary: 'Retrieves All tache by Responsable.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'responsable',
                in: 'query',
                required: true,
                description: 'Filter by the responsable.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                    new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data2(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Tache::class, $request, ['search']);
        $data2 = $this->tacheRepository->findAllTacheByDepartementOrUser($request, $entityManager);



        return $this->json($data2, 200, [], ['groups' => ['GetCollection:Tache']]);
    }




    #[Route('/projet/tache/export/by/responsables', name: 'app_projet_tache_export_by_responsables', methods: ['GET'])]
#[OA\Get(
    path: '/projet/tache/export/by/responsables',
    summary: 'Retrieves All taches by a list of responsables.',
    tags: ['Tache'],
    description: "Retrieves the collection of Tache resources filtered by a list of responsables.",
    security: [["bearerAuth" => []]],
    parameters: [
        new OA\Parameter(
            name: 'responsables',
            in: 'query',
            required: true,
            description: 'Comma-separated list of responsible user IDs (e.g. 345,355,354).',
            schema: new OA\Schema(type: 'string')
        ),
        new OA\Parameter(
            name: 'start_date',
            in: 'query',
            required: true,
            description: 'Start date (format: YYYY-MM-DD).',
            schema: new OA\Schema(type: 'string', format: 'date')
        ),
        new OA\Parameter(
            name: 'end_date',
            in: 'query',
            required: true,
            description: 'End date (format: YYYY-MM-DD).',
            schema: new OA\Schema(type: 'string', format: 'date')
        )
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Successful operation.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'execution', type: 'array', items: new OA\Items(type: 'object')),
                    new OA\Property(property: 'perspective', type: 'array', items: new OA\Items(type: 'object'))
                ]
            )
        ),
        new OA\Response(response: 404, description: 'Error 404: Not Found.'),
        new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
    ]
)]
public function dataByResponsables(Request $request): Response
{
    // 🔐 Vérification des droits d'accès
    $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

    // 📥 Lecture des paramètres
    $responsablesRaw = $request->query->get('responsables');
    $start = $request->query->get('start_date');
    $end = $request->query->get('end_date');

    if (!$responsablesRaw || !$start || !$end) {
        return $this->json(['error' => 'Missing required parameters.'], 400);
    }

    // 🧼 Nettoyage de la liste d'IDs
    $responsableIds = array_filter(array_map('intval', explode(',', $responsablesRaw)));

    if (empty($responsableIds)) {
        return $this->json(['error' => 'No valid responsible IDs provided.'], 400);
    }

    // 📊 Appel à la méthode du repository
    $result = $this->tacheRepository->suiviResponsables($responsableIds, $start, $end);

    return $this->json($result, 200, [], ['groups' => ['GetCollection:Tache']]);
}



    

    #[Route('/projet/tache/export/by/departement', name: 'app_projet_tache_export_by_departement', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/export/by/departement',
        summary: 'Retrieves All tache by Departement.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'departement_id',
                in: 'query',
                required: true,
                description: 'Filter by the departement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'start_date',
                in: 'query',
                required: true,
                description: 'Filter from this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'end_date',
                in: 'query',
                required: true,
                description: 'Filter to this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                    new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]

    public function data3(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        $departementId = (int) $request->query->get('departement_id');
        $start = $request->query->get('start_date');
        $end = $request->query->get('end_date');

        $result = $this->tacheRepository->suiviDepartement($departementId, $start, $end, $entityManager);



        return $this->json($result, 200, [], ['groups' => ['GetCollection:Tache']]);
    }

    #[Route('/projet/tache/export/by/projet', name: 'app_projet_tache_export_by_projet', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/export/by/projet',
        summary: 'Retrieves All tache by Projet.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet_id',
                in: 'query',
                required: true,
                description: 'Filter by the projet.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'start_date',
                in: 'query',
                required: false,
                description: 'Filter from this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'end_date',
                in: 'query',
                required: false,
                description: 'Filter to this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                    new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]

    public function data4(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        $projetId = (int) $request->query->get('projet_id');
        $start = $request->query->get('start_date');
        $end = $request->query->get('end_date');

        $result = $this->tacheRepository->suiviProjet($projetId, $start, $end, $entityManager);



        return $this->json($result, 200, [], ['groups' => ['GetCollection:Tache']]);
    }


     #[Route('/projet/tache/sum/statut', name: 'app_projet_tache_sum_statut', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/sum/statut',
        summary: 'Retrieves sum tache by statut.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet_id',
                in: 'query',
                required: true,
                description: 'Filter by the projet.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'valeur', type: 'integer', example: 1),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]

   #[Route('/projet/tache/sum/statut', name: 'app_projet_tache_sum_statut', methods: ['GET'])]
public function data5(Request $request): Response
{
    $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

    $projetId = (int) $request->query->get('projet_id');
    $result = $this->tacheRepository->countTachesParStatuts($projetId);

    return $this->json($result, 200);
}







#[Route('/projet/tache/export/recommendation', name: 'app_projet_tache_export_recommendation', methods: ['GET'])]
#[OA\Get(
    path: '/projet/tache/export/recommendation',
    summary: 'Retrieves All tache for recommendation.',
    tags: ['Tache'],
    description: "Retrieves the collection of Tache resources.",
    security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
    parameters: [
        new OA\Parameter(
            name: 'start_date',
            in: 'query',
            required: true,
            description: 'Filter from this date on created at (format: YYYY-MM-DD HH:MM:SS).',
            schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
        ),
        new OA\Parameter(
            name: 'end_date',
            in: 'query',
            required: true,
            description: 'Filter to this date on created at (format: YYYY-MM-DD HH:MM:SS).',
            schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Successful operation.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                                new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                            ]
                        )
                    ),
                    new OA\Property(property: 'total_items', type: 'integer', example: 100),
                    new OA\Property(property: 'current_page', type: 'integer', example: 1),
                    new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                ]
            )
        ),
        new OA\Response(response: 404, description: 'Error 404: Not Found.'),
        new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
    ]
)]

public function data6(Request $request, EntityManagerInterface $entityManager): Response
{
    // Récupération de l'utilisateur connecté et vérification des droits d'accès
    $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

    $start = $request->query->get('start_date');
    $end = $request->query->get('end_date');

    $result = $this->tacheRepository->suiviToutesTachesParDepartement( $start, $end, $entityManager);



    return $this->json($result, 200, [], ['groups' => ['GetCollection:Tache']]);
}




}
