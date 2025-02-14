<?php

namespace App\Controller\Acct\Recouvrement;

use App\Entity\Acct\Recouvrement;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Recouvrement")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/recouvrement/{id<([1-9][0-9]*)>}', name: 'app_acct_recouvrement_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/recouvrement/{id}',
        summary: 'Retrieves a Recouvrement resource.',
        tags: ['Recouvrement'],
        description: "Retrieves a Recouvrement resource.",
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
                        new OA\Property(property: 'idPieceFacture', type: 'string', example: '00011'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'vente 1'),
                        new OA\Property(property: 'montantNap', type: 'integer', example: 10000),
                        new OA\Property(property: 'montantTva', type: 'integer', example: 10000),
                        new OA\Property(property: 'montantIr', type: 'integer', example: 10000),
                        new OA\Property(property: 'montantHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'montantPenal', type: 'integer', example: 10000),
                        new OA\Property(property: 'tiers', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'typeVente', type: 'string', example: 'PRODUIT', description: "'PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'"),
                        new OA\Property(property: 'dateFacturation', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'statut', type: 'string', example: 'En cours', description: "'Règlement effectif', 'En cours', 'Litige', 'Litige résolu', 'Promesse de règlement', 'Contentieux', ''"),
                        new OA\Property(property: 'idProj', type: 'integer', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', example: '/uploads/acct/achat/creation/uniqueid.pdf', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Recouvrement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetRecouvrement');
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(Recouvrement::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Recouvrement']);
    }
}
