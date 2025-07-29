<?php

namespace App\Controller\Acct\Paiement;

use App\Entity\Acct\Paiement;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Acct\RecouvrementRepository;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Acct\PaiementRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Paiement")]
class GetReportController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private PaiementRepository $PaiementRepository, // Injection du repository directement
        private EngagementRepository $engagementRepository, // Injection du repository directement
        private JournalRepository $journalRepository, // Injection du repository directement
        private RecouvrementRepository $recouvrementRepository, // Injection du repository directement
        private UserRepository $userRepository
    ) {
    }

    #[Route('/acct/paiement/report', name: 'app_acct_paiement_get_report', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/paiement/report',
        summary: 'Retrieves the report of Paiement resources.',
        tags: ['Paiement'],
        description: "Retrieves the report of Paiement resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'journal',
                in: 'query',
                required: true,
                description: 'Filter by the journal.',
                schema: new OA\Schema(type: 'string', default: NULL)
            ),
            new OA\Parameter(
                name: 'mois',
                in: 'query',
                required: false,
                description: 'month of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'year of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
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
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionPaiement');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Paiement::class, $request, ['search']);
        $data = $this->PaiementRepository->findPaieReport($request);

        return $this->json($data, 200, [], ['groups' => 'GetCollection:Paiement']);
    }


    #[Route('/acct/treso/report', name: 'app_acct_treso_get_report', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/treso/report',
        summary: 'Retrieves the report of Paiement resources.',
        tags: ['Paiement'],
        description: "Retrieves the report of Paiement resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'mois',
                in: 'query',
                required: false,
                description: 'month of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'year of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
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
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data2(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionPaiement');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Paiement::class, $request, ['search']);
        $data = $this->PaiementRepository->findTresoReport($request);

        return $this->json($data, 200, [], ['groups' => 'GetCollection:Paiement']);
    }
}
