<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Security\AccessChecker;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PatchController extends AbstractController
{
    private FileService $fileService;
    private CrudService $crudService;
    private AccessChecker $accessChecker;
    private FunctionService $functionService;

    public function __construct(
        FileService $fileService,
        CrudService $crudService,
        AccessChecker $accessChecker,
        FunctionService $functionService,
    ) {
        $this->fileService = $fileService;
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
        $this->functionService = $functionService;
    }

    #[Route('/core/users/{id<([1-9][0-9]*)>}', name: 'app_core_users_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/core/users/{id}',
        summary: 'Updates the User resource.',
        tags: ['User'],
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
                        new OA\Property(property: 'username', type: 'string', example: 'username'),
                        new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                        new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                        new OA\Property(property: 'locale', type: 'string', example: 'en'),
                        new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                        new OA\Property(property: 'avatar', type: 'string', format: 'binary', description: 'User avatar image'),
                        new OA\Property(property: 'about', type: 'string', example: 'About')
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User partially updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'username'),
                        new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                        new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                        new OA\Property(property: 'locale', type: 'string', example: 'en'),
                        new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                        new OA\Property(property: 'avatar', type: 'string', example: '/uploads/avatars/uniqueid.jpg', description: 'URL of the avatar image'),
                        new OA\Property(property: 'about', type: 'string', example: 'About'),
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
    public function data(Request $request, User $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'PatchUser');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les données sont valides
        $this->crudService->entityValide($data, []);

        // Si le champ 'username' est présent, effectuer la vérification d'unicité
        if (isset($data['username'])) {
            // Vérifier si l'entité existe déjà avec un autre 'username', en excluant l'entité actuelle par son ID
            $this->crudService->entityVerified(User::class, ['username' => $data['username']], $entity->getId());
        }
        
        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['isVerified', 'isDelete', 'createdAt', 'updatedAt']);

        // Gestion de l'avatar
        if ($request->files->get('avatar')) {
            // Supprimez l'ancien fichier s'il existe
            if ($entity->getAvatar()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getAvatar());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('uploads_core_avatars_directory'), $request->files->get('avatar'));
            if ($filePath) {
                $data['avatar'] = $this->getParameter('uploads_core_avatars') . $filePath;
            }
        }

        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:User']);
    }
}