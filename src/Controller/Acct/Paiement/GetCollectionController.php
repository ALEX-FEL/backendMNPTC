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
class GetCollectionController extends AbstractController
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

    #[Route('/acct/paiement', name: 'app_acct_paiement_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/paiement',
        summary: 'Retrieves the collection of Paiement resources.',
        tags: ['Paiement'],
        description: "Retrieves the collection of Paiement resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'order_by',
                in: 'query',
                required: false,
                description: 'Specify the sort direction relative to the creation date. Use "ASC" or "DESC".',
                schema: new OA\Schema(type: 'string', enum: ['DESC', 'ASC'], default: 'DESC')
            ),
            new OA\Parameter(
                name: 'start_date',
                in: 'query',
                required: false,
                description: 'Filter from this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'end_date',
                in: 'query',
                required: false,
                description: 'Filter to this date on created at (format: YYYY-MM-DD HH:MM:SS).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'date',
                in: 'query',
                required: false,
                description: 'Filter on creation date (format: YYYY-MM-DD).',
                schema: new OA\Schema(type: 'string', format: 'date', default: NULL)
            ),
            new OA\Parameter(
                name: 'journal',
                in: 'query',
                required: false,
                description: 'Filter by the journal.',
                schema: new OA\Schema(type: 'string', default: NULL)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'The page number for pagination.',
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'The number of items per page. 0 to retrieve all.',
                schema: new OA\Schema(type: 'integer', default: 10)
            ),
            new OA\Parameter(
                name: 'is_delete',
                in: 'query',
                required: false,
                description: 'delete one.',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                required: false,
                description: 'The search string used to filter the results.',
                schema: new OA\Schema(type: 'string', default: NULL)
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
        $data = $this->PaiementRepository->findAllData($request, ['search']);

        // Paiementr les postes supprimer
        $deleteCount = $this->PaiementRepository->countDeletePaiement();

        // Ajouter le nombre de postes actifs aux données
        $data['delete_Paiement_count'] = $deleteCount;
        $data['Tier'] = $this->userRepository->findAllUsers();
        $data['Journal'] = $this->journalRepository->findAllTresorerie();
        $data['Engagement'] = $this->engagementRepository->findUnpayedEngagement();
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'GetCollection:Paiement']);
    }
}
