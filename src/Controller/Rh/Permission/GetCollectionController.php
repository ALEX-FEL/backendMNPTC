<?php

namespace App\Controller\Rh\Permission;

use App\Entity\Rh\Permission;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Rh\PermissionRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Permission")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private PermissionRepository $PermissionRepository, // Injection du repository directement
        private UserRepository $userRepository 
    ) {
    }

    #[Route('/rh/permission', name: 'app_rh_permission_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/rh/permission',
        summary: 'Retrieves the collection of Permission resources.',
        tags: ['Permission'],
        description: "Retrieves the collection of Permission resources.",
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
                name: 'demandeur',
                in: 'query',
                required: false,
                description: 'filter by the user',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'filter by the year',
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
                                    new OA\Property(property: 'demandeur', type: 'integer', example: 1),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                                    new OA\Property(property: 'personnelRemplacant', type: 'integer', example: 1),
                                    new OA\Property(property: 'projet', type: 'integer', example: 1),
                                    new OA\Property(property: 'statut', type: 'string', example: 'statut 1'),
                                    new OA\Property(property: 'cible', type: 'string', example: 'cible 1'),
                                    new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire 1'),
                                    new OA\Property(property: 'justificatifStatut', type: 'string', example: "/uploads/rh/permission/uniqueid.pdf"),
                                    new OA\Property(property: 'typeDemande', type: 'string', example: 'typeDemande'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionPermission');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Permission::class, $request, ['search']);
        $data = $this->PermissionRepository->findAllData($request, ['search']);

        // Permissionr les postes supprimer

        $compte = 42;
        // Ajouter le nombre de postes actifs aux données
        $data['Personnel'] = $this->userRepository->finduserByType($compte);
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'GetCollection:Permission']);
    }
}
