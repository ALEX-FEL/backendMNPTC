<?php

namespace App\Controller\Acct\Paiement;

use App\Entity\Acct\Paiement;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Paiement")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/paiement/{id<([1-9][0-9]*)>}', name: 'app_acct_paiement_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/paiement/{id}',
        summary: 'Retrieves a Paiement resource.',
        tags: ['Paiement'],
        description: "Retrieves a Paiement resource.",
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
                        new OA\Property(property: 'numeroBon', type: 'string', example: 'F0011'),
                        new OA\Property(property: 'montantPaiement', type: 'integer', example: 10000),
                        new OA\Property(property: 'engage', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'type', type: 'string', example: 'Dépense', description: "'Dépense', 'Recette'"),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'idPiecePaiement', type: 'integer', example: '00011'),
                        new OA\Property(property: 'pieceComptabilise', type: 'string', example: '/uploads/acct/tresorerie/uniqueid.pdf', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Paiement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetPaiement');
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(Paiement::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Paiement']);
    }
}
