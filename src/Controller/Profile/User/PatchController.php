<?php

namespace App\Controller\Profile\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Exception\AccessDeniedException;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PatchController extends AbstractController
{
    public function __construct(
        private FileService $fileService,
        private CrudService $crudService,
        private FunctionService $functionService,
    ) {
    }

    #[Route('/profile/user', name: 'app_profile_user_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/profile/user',
        summary: 'Updates the User resource.',
        tags: ['User'],
        description: "Updates the User resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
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
                description: 'Successful operation.',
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
                        new OA\Property(property: 'about', type: 'string', example: 'About'),
                        new OA\Property(property: 'avatar', type: 'string', example: '/uploads/avatars/uniqueid.jpg', description: 'URL of the avatar image'),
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
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        if (!$this->getUser() || !$this->getUser()->isVerified() || $this->getUser()->isDelete()) {
            throw new AccessDeniedException();
        }

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$this->getUser()) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);
        
        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['username', 'email', 'password', 'roles', 'isFirstLogin', 'isVerified', 'isDelete', 'createdAt', 'updatedAt']);

        // Gestion de l'avatar
        if ($request->files->get('avatar')) {
            // Supprimez l'ancien fichier s'il existe
            if ($this->getUser()->getAvatar()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $this->getUser()->getAvatar());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_core_avatars_directory'), $request->files->get('avatar'));
            if ($filePath) {
                $data['avatar'] = $this->getParameter('app_uploads_core_avatars') . $filePath;
            }
        }

        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($this->getUser(), $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:User']);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}
