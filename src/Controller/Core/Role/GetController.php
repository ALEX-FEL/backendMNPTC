<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Role;
use App\Repository\Core\AccessRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Role")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private AccessRepository $accessRepository,
    ) {
    }

    #[Route('/core/roles/{id<([1-9][0-9]*)>}', name: 'app_core_roles_get', methods: ['GET'])]
    #[OA\Get(
        path: '/core/roles/{id}',
        summary: 'Retrieves a Role resource.',
        tags: ['Role'],
        description: "Retrieves a Role resource.",
        security: [["bearerAuth" => []]],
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'SDE'),
                        new OA\Property(property: 'description', type: 'string', example: 'Service de Developpement'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Cadre'),
                        new OA\Property(property: 'isActif', type: 'boolean', example: true),
                        new OA\Property(property: 'IdDepartement', type: 'integer', example: 1),
                        new OA\Property(property: 'posteSup', type: 'integer', example: 1),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'access', type: 'array', items: new OA\Items(type: 'object'))
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Role $entity): Response
    {
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetRole');

        // Récupération du rôle via CrudService
        $role = $this->crudService->getEntity(Role::class, $entity->getId());

        // Récupération des accès du rôle via la relation (déjà gérée dans l'entité)
        $RoleAccess = $role->getRoleAccesses();

        // Récupération des accès groupés par catégorie avec le statut d'assignation
        $groupedAccesses = $this->accessRepository->getAccessGroupedByCategoryWithRoleStatus($role->getId());

        // Construction de la réponse JSON
        return $this->json([
            'id' => $role->getId(),
            'name' => $role->getName(),
            'statut' => $role->getStatut(),
            'description' => $role->getDescription(),
            'createdAt' => $role->getCreatedAt(),
            'updatedAt' => $role->getUpdatedAt(),
            'RoleAccess' => $RoleAccess, // Récupérés via la relation
            'access' => $groupedAccesses, // Ajout de la liste des accès groupés par catégorie
        ], Response::HTTP_OK, [], ['groups' => 'Get:Role']);
    }
}
