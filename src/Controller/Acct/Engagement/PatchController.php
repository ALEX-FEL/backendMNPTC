<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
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

#[OA\Tag(name: "Engagement")]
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
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/acct/engagement/{id<([1-9][0-9]*)>}', name: 'app_acct_engagement_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/engagement/{id}',
        summary: 'Updates the Engagement resource.',
        tags: ['Engagement'],
        description: "Updates the Engagement resource.",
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
                        new OA\Property(property: 'idPieceFacture', type: 'integer', example: '00011'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntTva', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntTtc', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntPenal', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntNap', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntIr', type: 'integer', example: 10000),
                        new OA\Property(property: 'tier', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'string', example: "JSGC"),
                        new OA\Property(property: 'typeOperation', type: 'integer', example: 211000),
                        // new OA\Property(property: 'typeVente', type: 'string', example: 'PRODUIT', description: "'PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'"),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        // new OA\Property(property: 'statut', type: 'string', example: 'En cours', description: "'En cours', 'Engagement Effectif'"),
                        new OA\Property(property: 'projet', type: 'int', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'idPieceFacture', type: 'integer', example: '00011'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntTva', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntTtc', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntPenal', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntNap', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntIr', type: 'integer', example: 10000),
                        new OA\Property(property: 'tier', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'typeOperation', type: 'integer', example: 211000),
                        // new OA\Property(property: 'typeVente', type: 'string', example: 'PRODUIT', description: "'PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'"),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        // new OA\Property(property: 'statut', type: 'string', example: 'En cours', description: "'En cours', 'Engagement Effectif'"),
                        new OA\Property(property: 'projet', type: 'int', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', example: '/uploads/acct/achat/creation/uniqueid.pdf', description: 'URL of the file'),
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
    public function data(Request $request, Engagement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchEngagement');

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
            $this->functionService->entityVerify(Engagement::class, ['idPieceFacture' => $data['idPieceFacture']], $entity->getId());
        }


        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['isDelete', 'createdAt', 'updatedAt']);

        // if (empty($data['typeOperation'])) {
        //     $data['typeOperation'] = 211000;
        // }else{
        //     $compteID = empty($data['typeOperation']) ? $this->compteRepository->findID($data['typeOperation']) : null;
        // }
        $journalID = !empty($data['journal']) ? $this->journalRepository->findID($data['journal']) : null;
        $compteID = !empty($data['typeOperation']) ? $this->compteRepository->findID($data['typeOperation']) : null;



        // Gestion de l'avatar
        if ($request->files->get('pjFacture')) {
            // Supprimez l'ancien fichier s'il existe
            if ($entity->getPjFacture()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getPjFacture());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_engagement_directory'), $request->files->get('pjFacture'));
            if ($filePath) {
                $data['pjFacture'] = $this->getParameter('app_uploads_acct_engagement') . $filePath;
            }
        }

        // Mettre à jour l'entité avec les données reçues
        try {
            if ($journalID !== null) {
                $data['journal'] = $this->journalRepository->find($journalID);
            } else {
                $data['journal'] = NULL;
            }
            if ($compteID !== null) {
                $data['typeOperation'] = $this->compteRepository->find($compteID);
            } else {
                $data['typeOperation'] = NULL;
            }
            $data['tier'] = $this->UserRepository->find($data['tier']);
            $data['projet'] = $this->projetRepository->find($data['projet']);
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Engagement']);
    }
}
