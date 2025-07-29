<?php

namespace App\Controller\Projet\ListeTache;

use App\Entity\Projet\ListeTache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ModeleTacheRepository;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Projet\ListeTacheRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ListeTache")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ListeTacheRepository $ListeTacheRepository, // Injection du repository directement
        private TacheRepository $tacheRepository,
        private UserRepository $userRepository,
        private ModeleTacheRepository $modeleTacheRepository,
    ) {
    }

    #[Route('/projet/liste_tache', name: 'app_projet_liste_tache_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/liste_tache',
        summary: 'Retrieves the collection of ListeTache resources.',
        tags: ['ListeTache'],
        description: "Retrieves the collection of ListeTache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'order_by',
                in: 'query',
                required: false,
                description: 'Specify the sort direction relative to the creation date. Use "ASC" or "DESC".',
                schema: new OA\Schema(type: 'string', enum: ['DESC', 'ASC'], default: 'DESC')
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
            new OA\Parameter(
                name: 'date',
                in: 'query',
                required: false,
                description: 'Filter on creation date (format: YYYY-MM-DD).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'The page number for pagination.',
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'The number of items per page. 0 to retrieve all.',
                schema: new OA\Schema(type: 'integer', default: 10)
            ),
            new OA\Parameter(
                name: 'is_delete',
                in: 'query',
                required: false,
                description: 'delete one.',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                required: false,
                description: 'The search string used to filter the results.',
                schema: new OA\Schema(type: 'string', default: NULL)
            ),
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'year of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'livrable',
                in: 'query',
                required: false,
                description: 'Filter by the livrable.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'modele',
                in: 'query',
                required: false,
                description: 'Filter by the modele of tache.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            )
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
                                    new OA\Property(property: 'modele', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'test'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 1),
                                    new OA\Property(property: 'periodicite', type: 'string', example: 'jour'), 
                                    new OA\Property(property: 'isAll', type: 'boolean', example: false),
                                    new OA\Property(
                                        property: 'groupe',
                                        type: 'array',
                                        items: new OA\Items(type: 'integer'),
                                        example: [1, 5, 8]
                                    ),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionListeTache');

        $compte = 42;
        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(ListeTache::class, $request, ['search']);
        $data = $this->ListeTacheRepository->findAllData($request, ['search']);
        $data['Personnel'] = $this->userRepository->finduserByType($compte);
        $data['Modele'] = $this->modeleTacheRepository->findAllModeleTache();

        // ListeTacher les postes supprimer

        // Ajouter le nombre de postes actifs aux données
        // $data['user'] = $this->getUser();
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['GetCollection:ListeTache']]);
    }
}
