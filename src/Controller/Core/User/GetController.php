<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Security\AccessChecker;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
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

    #[Route('/core/users/{id<[0-9]+>}', name: 'app_core_users_get', methods: ['GET'])]
    #[OA\Get(
        path: '/core/users/{id}',
        summary: 'Retrieves a User resource.',
        tags: ['User'],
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
        $data = $this->crudService->getEntity(User::class, $id);

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$data) {
            return $this->json(['error' => 'Error 404: Not Found.'], 404);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:User']);
    }
}