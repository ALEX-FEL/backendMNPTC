<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Acct\EngagementRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private EngagementRepository $engagementRepository,
        private UserRepository $userRepository,
        private CompteRepository $compteRepository,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/acct/engagement', name: 'app_acct_engagement_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/engagement',
        summary: 'Retrieves the collection of Engagement resources.',
        tags: ['Engagement'],
        description: "Retrieves the collection of Engagement resources.",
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
            ),
            new OA\Parameter(
                name: 'is_special',
                in: 'query',
                required: false,
                description: 'special one.',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
            new OA\Parameter(
                name: 'is_recouvrement',
                in: 'query',
                required: false,
                description: 'Recouvrement one.',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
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
                                    new OA\Property(property: 'idPieceFacture', type: 'integer', example: '00011'),
                                    new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                                    new OA\Property(property: 'mntTva', type: 'integer', example: 10000),
                                    new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                                    new OA\Property(property: 'mntTtc', type: 'integer', example: 10000),
                                    new OA\Property(property: 'mntPenal', type: 'integer', example: 10000),
                                    new OA\Property(property: 'mntNap', type: 'integer', example: 10000),
                                    new OA\Property(property: 'mntIr', type: 'integer', example: 10000),
                                    new OA\Property(property: 'tier', type: 'integer', example: 1),
                                    new OA\Property(property: 'journal', type: 'string', example: 1),
                                    new OA\Property(property: 'typeOperation', type: 'string', example: 'Marchandise', description: "'SPI', 'AG', 'SOUS TRAITANCE', 'Marchandise', 'Mission'"),
                                    // new OA\Property(property: 'typeVente', type: 'string', example: 'PRODUIT', description: "'PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'"),
                                    new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                                    // new OA\Property(property: 'statut', type: 'string', example: 'En cours', description: "'En cours', 'Paiement Effectif'"),
                                    new OA\Property(property: 'projet', type: 'string', example: 1),
                                    new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                                    new OA\Property(property: 'pjFacture', type: 'string', example: '/uploads/acct/achat/creation/uniqueid.pdf', description: 'URL of the file'),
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
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionEngagement');

        // Récupération des données
        $data = $this->engagementRepository->findAllData($request, ['search']);
        if (!$data) {
            return $this->json(['error' => 'No engagements found.'], Response::HTTP_NOT_FOUND);
        }

        // Récupération du nombre d'éléments supprimés
        $deleteEngagementCount = $this->engagementRepository->countDeleteEngagement();



        // Ajout des informations complémentaires
        $data['delete_Engagement_count'] = $deleteEngagementCount;
        $data['Projet'] = $this->projetRepository->findAllProjet();
        // $data['Tier'] = $this->userRepository->findAllUsers();
        // $data['Tier'] = $this->engagementRepository->finduserbytype();

        return $this->json($data, Response::HTTP_OK, [], ['groups' => 'GetCollection:Engagement']);
    }
}

