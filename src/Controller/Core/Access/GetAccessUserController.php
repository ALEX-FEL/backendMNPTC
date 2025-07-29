<?php

namespace App\Controller\Core\Access;

use App\Entity\Core\Access;
use App\Repository\Core\AccessRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Access")]
class GetAccessUserController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private AccessRepository $accessRepository,
    ) {
    }

    #[Route('/core/access/user', name: 'app_core_access_user_get', methods: ['GET'])]
    #[OA\Get(
        path: '/core/access/user',
        summary: 'Retrieves the collection of Access resources.',
        tags: ['Access'],
        description: "Retrieves the collection of Access resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [

            new OA\Parameter(
                name: 'user',
                in: 'query',
                required: true,
                description: 'User.',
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
                                    new OA\Property(property: 'name', type: 'string', example: 'tresorerie'),
                                    new OA\Property(property: 'description', type: 'string', example: 'tresorerie'),
                                    new OA\Property(property: 'categorie', type: 'string', example: 'Comptabilité'),
                                    new OA\Property(property: 'sousCategorie', type: 'string', example: 'tresorerie'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionAccess');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Access::class, $request, ['search']);
        $data = $this->accessRepository->findAllUserData($request);

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'GetCollection:Access']);
    }
}
