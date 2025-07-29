<?php

namespace App\Controller\Rh\ProgrammationConge;

use App\Entity\Rh\ProgrammationConge;
use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ProgrammationConge")]
class PatchDeleteLogicalController extends AbstractController
{
    public function __construct(
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/rh/programmation_conge/delete-logical/{id<([1-9][0-9]*)>}', name: 'app_rh_programmation_conge_delete_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/rh/programmation_conge/delete-logical/{id}',
        summary: 'Removes logical the Account resource.',
        tags: ['ProgrammationConge'],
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
    public function delete(ProgrammationConge $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'DeleteProgrammationConge');

        // Utiliser le service pour supprimer logiquement l'utilisateur
        $this->functionService->updateBooleanField(ProgrammationConge::class, $entity->getId(), 'isDelete', true);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Delete logical successfully.'], 200);
    }

    #[Route('/rh/programmation_conge/restore-logical/{id<([1-9][0-9]*)>}', name: 'app_act_programmation_conge_restore_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/rh/programmation_conge/restore-logical/{id}',
        summary: 'Restore logical the Account resource.',
        tags: ['ProgrammationConge'],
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
    public function restore(ProgrammationConge $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'RestoreUser');

        // Utiliser le service pour Restorer logiquement l'utilisateur
        $this->functionService->updateBooleanField(ProgrammationConge::class, $entity->getId(), 'isDelete', false);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Restore logical successfully.'], 200);
    }
}
