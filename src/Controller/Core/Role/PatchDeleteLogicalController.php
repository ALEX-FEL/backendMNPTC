<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Role;
use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Role")]
class PatchDeleteLogicalController extends AbstractController
{
    public function __construct(
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/roles/delete-logical/{id<([1-9][0-9]*)>}', name: 'app_acct_roles_delete_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/acct/roles/delete-logical/{id}',
        summary: 'Removes logical the Account resource.',
        tags: ['Role'],
        description: "Removes logical the Account resource.",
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
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Delete logical successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: Delete logical successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function delete(Role $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'DeleteRole');

        // Utiliser le service pour supprimer logiquement l'utilisateur
        $this->functionService->updateBooleanField(Role::class, $entity->getId(), 'isDelete', true);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Delete logical successfully.'], 200);
    }

    #[Route('/acct/roles/restore-logical/{id<([1-9][0-9]*)>}', name: 'app_act_roles_restore_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/acct/roles/restore-logical/{id}',
        summary: 'Restore logical the Account resource.',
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
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Restore logical successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 204: Restore logical successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function restore(Role $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'RestoreUser');

        // Utiliser le service pour Restorer logiquement l'utilisateur
        $this->functionService->updateBooleanField(Role::class, $entity->getId(), 'isDelete', false);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Restore logical successfully.'], 200);
    }
}
