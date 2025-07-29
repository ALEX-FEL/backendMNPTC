<?php

namespace App\Controller\Dcao\ProjetDcao;

use App\Entity\Dcao\ProjetDcao;
use App\Repository\Core\UserRepository;
use App\Repository\Dcao\ProjetDcaoRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\TypePrestationRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ProjetDcao")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
        private UserRepository $userRepository,
        private ProjetDcaoRepository $projetDcaoRepository,
        private LivrableRepository $livrableRepository,
    ) {
    }

    #[Route('/dcao/projet_dcao/{id<([1-9][0-9]*)>}', name: 'app_dcao_projet_dcao_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/dcao/projet_dcao/{id}',
        summary: 'Updates the ProjetDcao resource.',
        tags: ['ProjetDcao'],
        description: "Updates the ProjetDcao resource.",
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
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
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
                    ]
                )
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
    public function data(Request $request, ProjetDcao $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchProjetDcao');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Mettre à jour l'entité avec les données reçues
        try {
            if (!empty($data['groupement'])) {
                $data['groupement'] = $this->userRepository->find($data['groupement']);
            }

            if (!empty($data['mandataireGroupement'])) {
                $data['mandataireGroupement'] = $this->userRepository->find($data['mandataireGroupement']);
            }

            if (!empty($data['idAdjudicataire'])) {
                $data['idAdjudicataire'] = $this->userRepository->find($data['idAdjudicataire']);
            }


            if (!empty($data['livrable'])) {
                $data['livrable'] = $this->livrableRepository->find($data['livrable']);
            }

            if (!empty($data['ancienMarche'])) {
                $data['ancienMarche'] = $this->projetDcaoRepository->find($data['ancienMarche']);
            }

            foreach ($data as $key => $value) {
                if ($value === '') {
                    $data[$key] = null;
                }
            }
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:ProjetDcao']);
    }
}