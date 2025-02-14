<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class PatchVerifyController extends AbstractController
{
    public function __construct(
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/projet/projet/actif/{id<([1-9][0-9]*)>}', name: 'app_core_users_verify', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/projet/actif/{id}',
        summary: 'active the Projet resource.',
        tags: ['Projet'],
        description: "active the Projet resource.",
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
                        new OA\Property(property: 'message', type: 'string', example: 'active successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: active successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function delete(Projet $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'VerifyProjet');

        // Utiliser le service pour supprimer logiquement l'utilisateur
        $this->functionService->updateBooleanField(Projet::class, $entity->getId(), 'isActif', true);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'active successfully.'], 200);
    }

    #[Route('/projet/projet/unactive/{id<([1-9][0-9]*)>}', name: 'app_core_users_unverify', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/projet/unactive/{id}',
        summary: 'Unactive the Projet resource.',
        tags: ['Projet'],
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
                        new OA\Property(property: 'message', type: 'string', example: 'Unactive successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 204: Unactive successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function unactive(Projet $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'UnverifyProjet');

        // Utiliser le service pour Restorer logiquement l'utilisateur
        $this->functionService->updateBooleanField(Projet::class, $entity->getId(), 'isActif', false);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Unactive successfully.'], 200);
    }
}
