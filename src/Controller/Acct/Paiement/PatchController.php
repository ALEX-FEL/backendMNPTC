<?php

namespace App\Controller\Acct\Paiement;

use App\Entity\Acct\Paiement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Core\UserRepository;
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

#[OA\Tag(name: "Paiement")]
class PatchController extends AbstractController
{
    public function __construct(
        private FileService $fileService,
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
        private UserRepository $UserRepository,
        private CompteRepository $compteRepository,
        private EngagementRepository $engagementRepository,
    ) {
    }

    #[Route('/acct/paiement/{id<([1-9][0-9]*)>}', name: 'app_acct_paiement_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/paiement/{id}',
        summary: 'Updates the Paiement resource.',
        tags: ['Paiement'],
        description: "Updates the Paiement resource.",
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
                        new OA\Property(property: 'numeroBon', type: 'string', example: 'F0011'),
                        new OA\Property(property: 'montantPaiement', type: 'integer', example: 10000),
                        new OA\Property(property: 'engagement', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'string', example: "JSGC"),
                        new OA\Property(property: 'type', type: 'string', example: 'Dépense', description: "'Dépense', 'Recette'"),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'idPiecePaiement', type: 'integer', example: '00011'),
                        new OA\Property(property: 'pieceComptabilise', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'numeroBon', type: 'string', example: 'F0011'),
                        new OA\Property(property: 'montantPaiement', type: 'integer', example: 10000),
                        new OA\Property(property: 'engagement', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'string', example: "JSGC"),
                        new OA\Property(property: 'type', type: 'string', example: 'Dépense', description: "'Dépense', 'Recette'"),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'idPiecePaiement', type: 'integer', example: '00011'),
                        new OA\Property(property: 'pieceComptabilise', type: 'string', format: 'binary', description: 'URL of the file'),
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
    public function data(Request $request, Paiement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchPaiement');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Si le champ 'idPieceFacture' est présent, effectuer la vérification d'unicité
        if (isset($data['idPieceFacture'])) {
            // Vérifier si l'entité existe déjà avec un autre 'idPieceFacture', en excluant l'entité actuelle par son ID
            $this->functionService->entityVerify(Paiement::class, ['idPieceFacture' => $data['idPieceFacture']], $entity->getId());
        }


        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['isDelete', 'createdAt', 'updatedAt']);

        $journalID = (int) $this->journalRepository->findID($data['journal']);

        // Gestion de l'avatar
        if ($request->files->get('pieceComptabilise')) {
            // Supprimez l'ancien fichier s'il existe
            if ($entity->getPieceComptabilise()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getPieceComptabilise());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_paiement_directory'), $request->files->get('pieceComptabilise'));
            if ($filePath) {
                $data['pieceComptabilise'] = $this->getParameter('app_uploads_acct_paiement') . $filePath;
            }
        }

        // Mettre à jour l'entité avec les données reçues
        try {
            if (isset($journalID) && !empty($journalID)) {
                $data['journal'] = $this->journalRepository->find($journalID);
            }

            if (isset($data['engagement']) && !empty($data['engagement'])) {
                $data['engagement'] = $this->engagementRepository->find($data['engagement']);
            }
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Paiement']);
    }
}
