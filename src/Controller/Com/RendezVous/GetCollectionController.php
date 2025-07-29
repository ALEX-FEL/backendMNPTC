<?php

namespace App\Controller\Com\RendezVous;

use App\Entity\Com\RendezVous;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Com\RendezVousRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "RendezVous")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private RendezVousRepository $RendezVousRepository, 
        private UserRepository $userRepository,
        private DepartementRepository $departementRepository,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/com/rendez_vous', name: 'app_com_rendez_vous_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/com/rendez_vous',
        summary: 'Retrieves the collection of rendez_vous resources.',
        tags: ['RendezVous'],
        description: "Retrieves the collection of rendez_vous resources.",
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
                name: 'personnel',
                in: 'query',
                required: false,
                description: 'filter by the personnel',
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
                                    new OA\Property(property: 'personnel', type: 'integer', example: 1),
                                    new OA\Property(property: 'projet', type: 'integer', example: 80),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'strategieObtention', type: 'string', example: 'strategieObtention XXXX'),
                                    new OA\Property(property: "statut", type: "string", enum: ['Oui', 'Non'], example: "Oui"),
                                    new OA\Property(property: 'objectifSpecifique', type: 'string', example: 'objectifSpecifique XXX'),
                                    new OA\Property(property: 'personneRencontre', type: 'string', example: 'M. XXXX'),
                                    new OA\Property(property: 'dificulteRencontre', type: 'string', example: 'dificulteRencontre XXXX'),
                                    new OA\Property(property: 'objectifSuivant', type: 'string', example: 'objectifSuivant XXXX'),
                                    new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'montantDepense', type: 'integer', example: 1000),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionRendezVous');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(RendezVous::class, $request, ['search']);
        $data = $this->RendezVousRepository->findAllData($request, ['search']);
        $compte = 42;
        // GroupeTravailr les postes supprimer
        $data['Personnel'] = $this->userRepository->finduserByType($compte);
        $data['projet'] = $this->projetRepository->findAllProjet();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['GetCollection:RendezVous']]);
    }
}
