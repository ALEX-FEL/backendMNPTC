<?php

namespace App\Controller\Rh\Permission;

use App\Entity\Rh\Permission;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Permission")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private FileService $fileService,
        private UserRepository $userRepository,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/rh/permission/permission', name: 'app_permission_post', methods: ['POST'])]
    #[OA\Post(
        path: '/rh/permission/permission',
        summary: 'Creates a Permission resource.',
        tags: ['Permission'],
        description: "Creates a Permission resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'demandeur', type: 'integer', example: 1),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'personnelRemplacant', type: 'integer', example: 1),
                        new OA\Property(property: 'projet', type: 'integer', example: 1),
                        new OA\Property(property: 'statut', type: 'string', example: 'statut 1'),
                        new OA\Property(property: 'cible', type: 'string', example: 'cible 1'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire 1'),
                        new OA\Property(property: 'justificatifStatut', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'typeDemande', type: 'string', enum: ['Permission', 'Congé', 'Rendez-vous'], example: 'typeDemande'),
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
                        new OA\Property(property: 'demandeur', type: 'integer', example: 1),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'personnelRemplacant', type: 'integer', example: 1),
                        new OA\Property(property: 'projet', type: 'integer', example: 1),
                        new OA\Property(property: 'statut', type: 'string', example: 'statut 1'),
                        new OA\Property(property: 'cible', type: 'string', example: 'cible 1'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire 1'),
                        new OA\Property(property: 'justificatifStatut', type: 'string', example: "/uploads/rh/permission/uniqueid.pdf"),
                        new OA\Property(property: 'typeDemande', type: 'string', example: 'typeDemande'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostPermission');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new Permission();

            
        // Gestion du ficheValidation
        if ($request->files->get('justificatifStatut')) {
           
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_rh_permission_directory'), $request->files->get('justificatifStatut'));
            if ($filePath) {
                $data['justificatifStatut'] = $this->getParameter('app_uploads_rh_permission') . $filePath;
            }
        }
            
            if (isset($data['projet'])) {
                $data['projet'] = $this->projetRepository->find($data['projet']);
            }
            if (isset($data['demandeur'])) {
                $data['demandeur'] = $this->userRepository->find($data['demandeur']);
            }
            if (isset($data['personnelRemplacant'])) {
                $data['personnelRemplacant'] = $this->userRepository->find($data['personnelRemplacant']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Permission']);
    }
}