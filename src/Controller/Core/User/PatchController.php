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
class PatchController extends AbstractController
{
    private CrudService $crudService;
    private AccessChecker $accessChecker;

    public function __construct(
        CrudService $crudService,
        AccessChecker $accessChecker,
    ) {
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
    }

    #[Route('/core/users/{id<[0-9]+>}', name: 'app_core_users_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/users/{id}',
        summary: 'Updates the User resource.',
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'username', type: 'string', example: 'username'),
                    new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                    new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                    new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                    new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                    new OA\Property(property: 'locale', type: 'string', example: 'en'),
                    new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                    new OA\Property(property: 'avatar', type: 'string', format: 'binary', description: 'User avatar image'),
                    new OA\Property(property: 'about', type: 'string', example: 'About')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User partially updated successfully',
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
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request, User $entity = null): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        if (!$this->isGranted('ROLE_ADMIN') && !$this->accessChecker->access($this->getUser(), 'PatchUser')) {
            return $this->json(['error' => 'Error 403: Access denied.'], 403);
        }

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            return $this->json(['error' => 'Error 404: Not Found.'], 404);
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les données sont valides
        if (!$data) {
            return $this->json(['error' => 'Error 400: Invalid data.'], 400);
        }
        // Exclure certains champs non modifiables
        $excludedFields = ['password', 'roles', 'createdAt', 'updatedAt']; // Ajouter d'autres champs si nécessaire
        foreach ($excludedFields as $field) {
            if (array_key_exists($field, $data)) {
                unset($data[$field]);
            }
        }

        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Error 500: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:User']);
    }
}