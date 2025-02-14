<?php

namespace App\Controller\Acct\Recouvrement;

use App\Entity\Acct\Recouvrement;
use App\Repository\Acct\JournalRepository;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Recouvrement")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
        private UserRepository $UserRepository,
    ) {
    }

    #[Route('/acct/recouvrement', name: 'app_acct_recouvrement_post', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/recouvrement',
        summary: 'Creates a Recouvrement resource.',
        tags: ['Recouvrement'],
        description: "Creates a Recouvrement resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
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
                response: 201,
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
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostRecouvrement');

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['idPieceFacture']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(Recouvrement::class, ['idPieceFacture' => $data['idPieceFacture']]);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new Recouvrement();


            $data['journal'] = $this->journalRepository->find($data['journal']);
            $data['tiers'] = $this->UserRepository->find($data['tiers']);

            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Recouvrement']);
    }
}