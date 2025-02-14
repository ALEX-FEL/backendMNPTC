<?php

namespace App\Controller\Acct\Recouvrement;

use App\Entity\Acct\Recouvrement;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Recouvrement")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/recouvrement/{id<([1-9][0-9]*)>}', name: 'app_acct_recouvrement_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/acct/recouvrement/{id}',
        summary: 'Updates the Recouvrement resource.',
        tags: ['Recouvrement'],
        description: "Updates the Recouvrement resource.",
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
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
                ]
            )
        ),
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
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request, Recouvrement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchRecouvrement');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Si le champ 'name' est présent, effectuer la vérification d'unicité
        if (isset($data['idPieceFacture'])) {
            // Vérifier si l'entité existe déjà avec un autre 'name', en excluant l'entité actuelle par son ID
            $this->functionService->entityVerify(Recouvrement::class, ['idPieceFacture' => $data['idPieceFacture']], $entity->getId());
        }

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Recouvrement']);
    }
}