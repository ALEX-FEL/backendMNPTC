<?php

namespace App\Controller\Rh\Reclamation;

use App\Entity\Rh\Reclamation;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reclamation")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/rh/reclamation/{id<([1-9][0-9]*)>}', name: 'app_rh_reclamation_get', methods: ['GET'])]
    #[OA\Get(
        path: '/rh/reclamation/{id}',
        summary: 'Retrieves a Reclamation resource.',
        tags: ['Reclamation'],
        description: "Retrieves a Reclamation resource.",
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
                        new OA\Property(property: 'personnel', type: 'integer', example: 1),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'dateReclamation', type: 'string', format: 'date', example: '2025-05-09'),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'Commentaire 1'),
                        new OA\Property(property: 'PJ', type: 'string', example: "/uploads/rh/core/uniqueid.pdf"),
                        new OA\Property(property: 'Type', type: 'string', example: 'Accident'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Reclamation $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetReclamation');
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(Reclamation::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Reclamation']);
    }
}
