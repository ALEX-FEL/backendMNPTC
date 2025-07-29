<?php

namespace App\Controller\Projet\Livrable;

use App\Entity\Projet\Livrable;
use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;

#[OA\Tag(name: "Livrable")]
class PatchDeleteLogicalController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    public function __construct(
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        EntityManagerInterface $entityManager
    ) {
        $this->entityManager = $entityManager;
    }

    #[Route('/projet/livrable/delete-logical/{id<([1-9][0-9]*)>}', name: 'app_projet_livrable_delete_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/livrable/delete-logical/{id}',
        summary: 'Removes logical the Account resource.',
        tags: ['Livrable'],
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
    // public function delete(Livrable $entity): Response
    // {
    //     // Récupération de l'utilisateur connecté et vérification des droits d'accès
    //     $user = $this->getUser();
    //     $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'DeleteLivrable');

    //     // Utiliser le service pour supprimer logiquement l'utilisateur
    //     $this->functionService->updateBooleanField(Livrable::class, $entity->getId(), 'isDelete', true);

    //     // Retourner la réponse JSON
    //     return $this->json(['code' => 200, 'message' => 'Delete logical successfully.'], 200);
    // }

    public function delete(Livrable $entity): Response
    {
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'DeleteLivrable');

        // Supprimer logiquement le livrable
        $entity->setDelete(true);

        // Supprimer logiquement toutes les tâches associées
        foreach ($entity->getTaches() as $tache) {
            $tache->setDelete(true);
        }

        // Persist les changements dans la base de données
        $this->entityManager->flush();

        return $this->json(['code' => 200, 'message' => 'Delete logical successfully.'], 200);
    }

    #[Route('/projet/livrable/restore-logical/{id<([1-9][0-9]*)>}', name: 'app_projet_livrable_restore_logical', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/livrable/restore-logical/{id}',
        summary: 'Restore logical the Account resource.',
        tags: ['Livrable'],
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
    public function restore(Livrable $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'RestoreUser');

        // Utiliser le service pour Restorer logiquement l'utilisateur
        $this->functionService->updateBooleanField(Livrable::class, $entity->getId(), 'isDelete', false);

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Restore logical successfully.'], 200);
    }

}
