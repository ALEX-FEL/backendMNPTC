<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\GroupeTravailRepository;
use App\Repository\Projet\ProgrammeRepository;
use App\Repository\Projet\IndicateurRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Projet\ProjetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $ProjetRepository, // Injection du repository directement
        private ProgrammeRepository $programmeRepository,
        private UserRepository $userRepository,
        private IndicateurRepository $indicateurRepository,
        private GroupeTravailRepository $groupeTravailRepository,
    ) {
    }

    #[Route('/projet/projet', name: 'app_projet_projet_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/projet',
        summary: 'Retrieves the collection of Projet resources.',
        tags: ['Projet'],
        description: "Retrieves the collection of Projet resources.",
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
                name: 'programme',
                in: 'query',
                required: false,
                description: 'Filter by the programme.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'indicateur',
                in: 'query',
                required: false,
                description: 'Filter by the indicateur.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'is_actif',
                in: 'query',
                required: false,
                description: 'actif one.',
                schema: new OA\Schema(type: 'boolean', default: true)
            ),
            new OA\Parameter(
                name: 'is_dcao',
                in: 'query',
                required: false,
                description: 'dcao one.',
                schema: new OA\Schema(type: 'boolean', default: NULL)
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
                                    new OA\Property(property: 'name', type: 'integer', example: 'Peojet XXX'),
                                    new OA\Property(property: 'budgetObjectif', type: 'string', example: 1500000),
                                    new OA\Property(property: 'projetAssocier', type: 'integer', example: 80),
                                    new OA\Property(property: 'marcheDcao', type: 'integer', example: 81),
                                    new OA\Property(property: 'client', type: 'integer', example: 200),
                                    new OA\Property(property: 'montant', type: 'integer', example: 1500000),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'duree', type: 'integer', example: 90),
                                    new OA\Property(property: 'ficheValidation', type: 'string', example: "/uploads/acct/achat/creation/uniqueid.pdf"),
                                    new OA\Property(property: 'gestionnaire', type: 'integer', example: 1),
                                    new OA\Property(property: 'delegue', type: 'integer', example: 354),
                                    new OA\Property(property: 'superviseur', type: 'integer', example: 345),
                                    new OA\Property(property: 'indicateur', type: 'integer', example: 1),
                                    new OA\Property(property: 'Programme', type: 'integer', example: 1),
                                    new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionProjet');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Projet::class, $request, ['search']);
        $data = $this->ProjetRepository->findAllData($request, ['search']);

        // Projetr les postes supprimer 
        $deleteCount = $this->ProjetRepository->countDeleteProjet();
        $compte = 42;
        $compte2 = 7;

        // Ajouter le nombre de postes actifs aux données
        $data['delete_Projet_count'] = $deleteCount;
        $data['ProjetCloturer'] = $this->ProjetRepository->findclosed();
        $data['ProjetDCAO'] = $this->ProjetRepository->findAllDCAO();
        $data['Indicateur'] = $this->indicateurRepository->findAllIndicateur();
        $data['Programme'] = $this->programmeRepository->findAllProgrammebyYear();
        $data['Personnel'] = $this->userRepository->finduserByType($compte);
        $data['Client'] = $this->userRepository->finduserByType($compte2);
        $data['Groupe'] = $this->groupeTravailRepository->findAllGroupeTravail();
        // $data['user'] = $this->getUser();
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['GetCollection:Projet']]);
    }
}
