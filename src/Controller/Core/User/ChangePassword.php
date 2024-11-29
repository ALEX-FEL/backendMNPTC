<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Security\AccessChecker;
use App\Exception\AccessDeniedException;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[OA\Tag(name: "User")]
class ChangePassword extends AbstractController
{
    private CrudService $crudService;
    private AccessChecker $accessChecker;
    private FunctionService $functionService;
    private UserPasswordHasherInterface $passwordEncoder;

    public function __construct(
        CrudService $crudService,
        AccessChecker $accessChecker,
        FunctionService $functionService,
        UserPasswordHasherInterface $passwordEncoder,
    ) {
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
        $this->functionService = $functionService;
        $this->passwordEncoder = $passwordEncoder;
    }

    #[Route('/core/users/change-password', name: 'app_core_users_change_password', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/users/change-password',
        summary: 'Change the password of the logged in user.',
        tags: ['User'],
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'currentPassword', type: 'string', example: '1234'),
                    new OA\Property(property: 'password', type: 'string', example: '12345678'),
                    new OA\Property(property: 'repeatPassword', type: 'string', example: '12345678')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User partially updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Password changed successfully.'),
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
        $user = $this->getUser();
        if (!$user || !$user->isVerified() || $user->isDelete()) {
            throw new AccessDeniedException();
        }

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$user) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les données sont valides
        $this->crudService->entityValide($data, ['currentPassword', 'password', 'repeatPassword']);

        if (!$this->passwordEncoder->isPasswordValid($user, $data['currentPassword'])) {
            return $this->json(['code' => '400', 'message' => 'The current password is incorrect.'], 400);
        }

        if ($data['password'] !== $data['repeatPassword']) {
            return $this->json(['code' => '400', 'message' => 'New password and confirmation do not match.'], 400);
        }

        if (strlen($data['password']) < 4) {
            return $this->json(['code' => '400', 'message' => 'Password must be at least 8 characters long.'], 400);
        }

        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->alloweFields($data, ['password']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $user->setFirstLogin(false);
            $data = $this->crudService->patchEntity($user, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => '200', 'message' => 'Password changed successfully.'], 200);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}