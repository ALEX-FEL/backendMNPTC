<?php

namespace App\Controller\Acct\Compte;

use App\Entity\Acct\Compte;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Acct\CompteRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Compte")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private CompteRepository $CompteRepository // Injection du repository directement
    ) {
    }

    #[Route('/acct/compte', name: 'app_acct_compte_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/compte',
        summary: 'Retrieves the collection of Compte resources.',
        tags: ['Compte'],
        description: "Retrieves the collection of Compte resources.",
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
                name: 'classe',
                in: 'query',
                required: false,
                description: 'Filter by the classe account.',
                schema: new OA\Schema(type: 'integer', default: NULL)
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
                                    new OA\Property(property: 'codeCpt', type: 'integer', example: '101300'),
                                    new OA\Property(property: 'libelleCpt', type: 'string', example: 'CAPITAL SOCIAL'),
                                    new OA\Property(property: 'classe', type: 'integer', example: 1),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'capital social versé amorti'),
                                    new OA\Property(property: 'justificatif', type: 'string', example: '/uploads/acct/compte/creation/uniqueid.pdf', description: 'URL of the files'),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionCompte');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Compte::class, $request, ['search']);
        $data = $this->CompteRepository->findAllData($request, ['search']);

        // Compter les postes supprimer
        $deleteCount = $this->CompteRepository->countDeleteCompte();

        // Ajouter le nombre de postes actifs aux données
        $data['delete_Compte_count'] = $deleteCount;
        // $data['user'] = $this->getUser();
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['GetCollection:Compte']]);
    }
}
