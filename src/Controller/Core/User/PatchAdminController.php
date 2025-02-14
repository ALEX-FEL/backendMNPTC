<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PatchAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/core/users/add-admin/{id<([1-9][0-9]*)>}', name: 'app_core_users_add_admin', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/users/add-admin/{id}',
        summary: 'Add administrative rights.',
        tags: ['User'],
        description: "Add administrative rights.",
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
                        new OA\Property(property: 'message', type: 'string', example: 'Administrator permission has been added successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: Administrator permission has been added successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function add(User $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'AddAdminUser');

        $entity->setRoles(["ROLE_ADMIN"]);
        $this->em->flush();

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Administrator permission has been added successfully.'], 200);
    }

    #[Route('/core/users/remove-admin/{id<([1-9][0-9]*)>}', name: 'app_core_users_remove_admin', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/users/remove-admin/{id}',
        summary: 'Remove administrative rights.',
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
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Administrator permission has been removed successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 204: Administrator permission has been removed successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function remove(User $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'RemoveAdminUser');

        $entity->setRoles([]);
        $this->em->flush();

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Administrator permission has been removed successfully.'], 200);
    }
}
