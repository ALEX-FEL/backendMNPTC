<?php

namespace App\Controller\Dcao\ProjetDcao;

use App\Entity\Dcao\ProjetDcao;
use App\Repository\Dcao\DepouillementMarcheRepository;
use App\Repository\Dcao\ProjetDcaoRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ProjetDcao")]
class GetbylivrableController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private DepouillementMarcheRepository $depouillementMarcheRepository,
        private ProjetDcaoRepository $ProjetDcaoRepository,
    ) {
    }

    #[Route('/dcao/projet_dcao_by_livrable/{id<([1-9][0-9]*)>}', name: 'app_dcao_projet_dcao_by_livrable_get', methods: ['GET'])]
    #[OA\Get(
        path: '/dcao/projet_dcao_by_livrable/{id}',
        summary: 'Retrieves a ProjetDcao resource.',
        tags: ['ProjetDcao'],
        description: "Retrieves a ProjetDcao resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The livrable ID',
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
                        new OA\Property(property: 'anneeFin', type: 'integer', example: 2025),
                        new OA\Property(property: 'dateTransmission', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
                        new OA\Property(property: 'pvDepouillement', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    // public function data(ProjetDcao $entity): Response
    // {
    //     // Récupération de l'utilisateur connecté et vérification des droits d'accès
    //     $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetProjetDcao');
    //     // Appeler le service pour récupérer les données

    //     // $data[] = $this->crudService->getEntity(ProjetDcao::class, $entity->getId());
    //     $data = $this->ProjetDcaoRepository->findDataByLivrable($request);
    //     $data['depouillement'] = $this->depouillementMarcheRepository->findDepouillementByProjet($data['id']);
    //     // $data['user'] = $this->getUser();

    //     // Retourner la réponse JSON
    //     return $this->json($data, 200, [], ['groups' => ['Get:ProjetDcao']]);
    // }



    public function data(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetProjetDcao');

        // Récupérer le projet DCAO en fonction du livrable
        $projet = $this->ProjetDcaoRepository->findDataByLivrable($id);

        if (!$projet) {
            return $this->json(['message' => 'Projet DCAO non trouvé pour ce livrable'], 404);
        }

        $projetId = $projet->getId();
        $depouillement = $this->depouillementMarcheRepository->findDepouillementByProjet($projetId);

        return $this->json([
            'projet' => $projet,
            'depouillement' => $depouillement,
        ], 200, [], ['groups' => ['Get:ProjetDcao']]);
    }
}
