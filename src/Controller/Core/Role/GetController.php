<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Role;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Security\AccessChecker;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Role")]
class GetController extends AbstractController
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

    #[Route('/core/roles/{id<[0-9]+>}', name: 'app_core_roles_get', methods: ['GET'])]
    #[OA\Get(
        path: '/core/roles/{id}',
        summary: 'Retrieves a Role resource.',
        tags: ['Role'],
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The entity ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Admin'),
                        new OA\Property(property: 'description', type: 'string', example: 'Administrator role with full access'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(int $id): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        if (!$this->isGranted('ROLE_ADMIN') && !$this->accessChecker->access($this->getUser(), 'PatchUser')) {
            return $this->json(['error' => 'Error 403: Access denied.'], 403);
        }
        
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(Role::class, $id);

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$data) {
            return $this->json(['error' => 'Error 404: Not Found.'], 404);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Role']);
    }
}