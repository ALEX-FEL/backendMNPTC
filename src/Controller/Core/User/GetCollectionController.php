<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Security\AccessChecker;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class GetCollectionController extends AbstractController
{
    private CrudService $crudService;
    private AccessChecker $accessChecker;

    public function __construct(
        crudService $crudService,
        AccessChecker $accessChecker,
    ) {
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
    }

    #[Route('/core/users', name: 'app_core_users_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/core/users',
        summary: 'Retrieves the collection of User resources.',
        tags: ['User'],
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'is_delete',
                in: 'query',
                required: false,
                description: 'Use "true", or "false".',
                schema: new OA\Schema(type: 'string', enum: ['true', 'false'], default: null)
            ),
            new OA\Parameter(
                name: 'is_verified',
                in: 'query',
                required: false,
                description: 'Use "true", or "false".',
                schema: new OA\Schema(type: 'string', enum: ['true', 'false'], default: null)
            ),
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
                name: 'search',
                in: 'query',
                required: false,
                description: 'The search string used to filter the results.',
                schema: new OA\Schema(type: 'string', default: NULL)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation',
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
                                    new OA\Property(property: 'username', type: 'string', example: 'username'),
                                    new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                                    new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                                    new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                                    new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                                    new OA\Property(property: 'locale', type: 'string', example: 'en'),
                                    new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                                    new OA\Property(property: 'avatar', type: 'string', example: '/uploads/avatars/uniqueid.jpg', description: 'URL of the avatar image'),
                                    new OA\Property(property: 'about', type: 'string', example: 'About'),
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
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'GetCollectionUser');
        
        // Appeler le service pour récupérer les données avec pagination et recherche
        $data = $this->crudService->getCollectionEntity(User::class, $request, ['search']);

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'GetCollection:User']);
    }
}
