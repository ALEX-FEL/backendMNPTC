<?php

namespace App\Controller\Rh\Permission;

use App\Entity\Rh\Permission;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Permission")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/rh/permission/{id<([1-9][0-9]*)>}', name: 'app_rh_permission_get', methods: ['GET'])]
    #[OA\Get(
        path: '/rh/permission/{id}',
        summary: 'Retrieves a Permission resource.',
        tags: ['Permission'],
        description: "Retrieves a Permission resource.",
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'demandeur', type: 'integer', example: 1),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'personnelRemplacant', type: 'integer', example: 1),
                        new OA\Property(property: 'projet', type: 'integer', example: 1),
                        new OA\Property(property: 'statut', type: 'string', example: 'statut 1'),
                        new OA\Property(property: 'cible', type: 'string', example: 'cible 1'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire 1'),
                        new OA\Property(property: 'justificatifStatut', type: 'string', example: "/uploads/rh/permission/uniqueid.pdf"),
                        new OA\Property(property: 'typeDemande', type: 'string', example: 'typeDemande'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Permission $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetPermission');
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(Permission::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Permission']);
    }
}
