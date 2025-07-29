<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Core\UserCompteRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use App\Service\Core\FileService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
        private UserRepository $UserRepository,
        private CompteRepository $compteRepository,
        private FileService $fileService,
        private ProjetRepository $projetRepository,
        private LivrableRepository $livrableRepository,
    ) {
    }

    #[Route('/acct/engagement', name: 'app_acct_engagement_post', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/engagement',
        summary: 'Creates a Engagement resource.',
        tags: ['Engagement'],
        description: "Creates a Engagement resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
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
                        new OA\Property(property: 'projet', type: 'string', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: "typeEngage", type: "string", enum: ['Ordinaire', 'Special'], example: "Ordinaire"),
                        new OA\Property(property: 'isRecouvrement', type: 'boolean', example: false, description: 'Indique si c\'est un recouvrement'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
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
                        new OA\Property(property: 'projet', type: 'string', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', example: '/uploads/acct/achat/creation/uniqueid.pdf', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: "typeEngage", type: "string", enum: ['Ordinaire', 'Special'], example: "Ordinaire"),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostEngagement');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // $journalID = 1;
        // $compteID = 1;

        if (!empty($data['livrable'])) {
            $data['livrable'] = $this->livrableRepository->find($data['livrable']);
        }

        $journalID = !empty($data['journal']) ? $this->journalRepository->findID($data['journal']) : null;
        $compteID = !empty($data['typeOperation']) ? $this->compteRepository->findID($data['typeOperation']) : null;


        // Gestion de pjFacture
        if ($request->files->get('pjFacture')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_engagement_directory'), $request->files->get('pjFacture'));
            if ($filePath) {
                $data['pjFacture'] = $this->getParameter('app_uploads_acct_engagement') . $filePath;
            }
        }



        // Poster l'entité avec les données reçues
        try {
            $entity = new Engagement();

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

            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Engagement']);
    }
}