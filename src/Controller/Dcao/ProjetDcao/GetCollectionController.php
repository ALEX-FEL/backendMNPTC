<?php

namespace App\Controller\Dcao\ProjetDcao;

use App\Entity\Dcao\ProjetDcao;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Dcao\ProjetDcaoRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ProjetDcao")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetDcaoRepository $ProjetDcaoRepository, // Injection du repository directement
        private TacheRepository $tacheRepository,
    ) {
    }

    #[Route('/dcao/projet_dcao', name: 'app_dcao_projet_dcao_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/dcao/projet_dcao',
        summary: 'Retrieves the collection of ProjetDcao resources.',
        tags: ['ProjetDcao'],
        description: "Retrieves the collection of ProjetDcao resources.",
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
                                    new OA\Property(property: 'objetMarche', type: 'string', example: 'Objet'),
                                    new OA\Property(property: 'nomMarche', type: 'string', example: 'Nom Marche'),
                                    new OA\Property(property: 'dateProposition', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'dateValidation', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'ancienMarche', type: 'integer', example: 1),
                                    new OA\Property(property: 'referMarche', type: 'string', example: 'reference'),
                                    new OA\Property(property: 'client', type: 'integer', example: 1),
                                    new OA\Property(property: 'montantTTCPrevisionnel', type: 'integer', example: 1000),
                                    new OA\Property(property: "typeAppelOffres", type: "string", enum: ['ASMI', 'AONO', 'AONR', 'AOIR', 'DC', 'Gré à Gré', 'AOIO', 'Demande de proposition', 'Autres'], example: "ASMI"),
                                    new OA\Property(property: "typeAttribution", type: "string", enum: ['Moins Disant', 'Mieux Disant', 'Autres'], example: "Moins Disant"),
                                    new OA\Property(property: 'dateDepotOffre', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'dateDepouillementOffre', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'montantCautionSoumission', type: 'integer', example: 1000),
                                    new OA\Property(property: 'montantAchatQuittance', type: 'integer', example: 1000),
                                    new OA\Property(property: 'coutPrevisionnelRevision', type: 'integer', example: 1000),
                                    new OA\Property(property: 'groupement', type: 'integer', example: 1),
                                    new OA\Property(property: 'mandataireGroupement', type: 'integer', example: 1),
                                    new OA\Property(property: "statutFinalMarche", type: "string", enum: ['En cours', 'Annule', 'Depose', 'Non Depose', 'Rejet Interne du Marche'], example: "En cours"),
                                    new OA\Property(property: 'budgetTotalMontage', type: 'integer', example: 1000),
                                    new OA\Property(property: 'depenseTotale', type: 'integer', example: 1000),
                                    new OA\Property(property: 'compteExploitation', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'nombreCv', type: 'integer', example: 1),
                                    new OA\Property(property: 'nombreFicheTechnique', type: 'integer', example: 1),
                                    new OA\Property(property: "typeOffreFinanciere", type: "string", enum: ['Classique', 'SPI', 'PROFORMA'], example: "Classique"),
                                    new OA\Property(property: "typeOffreTechnique", type: "string", enum: ['Classique', 'SPI'], example: "Classique"),
                                    new OA\Property(property: "ressourceExterneDepartement", type: "string", enum: ['DRDE', 'Consultant Externe'], example: "DRDE"),
                                    new OA\Property(property: 'dateSignatureAttribution', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'idAdjudicataire', type: 'integer', example: 1),
                                    new OA\Property(property: 'noteTechniqueAdjudicataire', type: 'integer', example: 10),
                                    new OA\Property(property: 'montantTtcAdjudicataire', type: 'integer', example: 1000),
                                    new OA\Property(property: 'montantHtAdjudicataire', type: 'integer', example: 1000),
                                    new OA\Property(property: 'netPercevoir', type: 'integer', example: 1000),
                                    new OA\Property(property: 'irp', type: 'integer', example: 1000),
                                    new OA\Property(property: 'tva', type: 'integer', example: 1000),
                                    new OA\Property(property: 'communiqueAttribution', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'decisionAttribution', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'notificationAttribution', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'daoMarche', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'offreTechnique', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'offreFinanciere', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'offreAdministrative', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'anneeDebut', type: 'integer', example: 2024),
                                    new OA\Property(property: 'anneeDebut', type: 'integer', example: 2025),
                                    new OA\Property(property: 'dateTransmission', type: 'string', format: 'date', example: '2025-01-09'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'pvDepouillement', type: 'string', format: 'binary', description: 'URL of the file'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionProjetDcao');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(ProjetDcao::class, $request, ['search']);
        $data = $this->ProjetDcaoRepository->findAllData($request, ['search']);

        // ProjetDcaor les postes supprimer
        $deleteCount = $this->ProjetDcaoRepository->countDeleteProjetDcao();

        // Ajouter le nombre de postes actifs aux données
        $data['delete_ProjetDcao_count'] = $deleteCount;
        // $data['user'] = $this->getUser();
        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['GetCollection:ProjetDcao']]);
    }
}
