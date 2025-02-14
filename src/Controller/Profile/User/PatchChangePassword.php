<?php

namespace App\Controller\Profile\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Exception\AccessDeniedException;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[OA\Tag(name: "User")]
class PatchChangePassword extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private UserPasswordHasherInterface $passwordEncoder,
    ) {
    }

    #[Route('/profile/user/change-password', name: 'app_profile_user_change_password', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/profile/user/change-password',
        summary: 'Change the password of the logged in user.',
        tags: ['User'],
        description: "Change the password of the logged in user.",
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
                description: 'Successful operation.',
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
        if (!$this->getUser() || !$this->getUser()->isVerified() || $this->getUser()->isDelete()) {
            throw new AccessDeniedException();
        }

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$this->getUser()) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['currentPassword', 'password', 'repeatPassword']);

        if (!$this->passwordEncoder->isPasswordValid($this->getUser(), $data['currentPassword'])) {
            return $this->json(['code' => 400, 'message' => 'The current password is incorrect.'], 400);
        }

        if ($data['password'] !== $data['repeatPassword']) {
            return $this->json(['code' => 400, 'message' => 'New password and confirmation do not match.'], 400);
        }

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->allowFields($data, ['password']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $this->getUser()->setFirstLogin(false);
            $data = $this->crudService->patchEntity($this->getUser(), $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Password changed successfully.'], 200);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}
