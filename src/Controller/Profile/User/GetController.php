<?php

namespace App\Controller\Profile\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Exception\AccessDeniedException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\Authentication\Token\SwitchUserToken;
use Lexik\Bundle\JWTAuthenticationBundle\Security\Authenticator\Token\JWTPostAuthenticationToken;

#[OA\Tag(name: "User")]
class GetController extends AbstractController
{
    public function __construct(
        private Security $security,
        private CrudService $crudService,
    ) {
    }

    #[Route('/profile/user', name: 'app_profile_user_get', methods: ['GET'])]
    #[OA\Get(
        path: '/profile/user',
        summary: 'Retrieves a User resource.',
        tags: ['User'],
        description: "Retrieves a User resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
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
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        if (!$this->getUser() || !$this->getUser()->isVerified() || $this->getUser()->isDelete()) {
            throw new AccessDeniedException();
        }

        // Récupère le token de sécurité contenant les informations de l'utilisateur authentifié.
        $token = $this->security->getToken();
        if ($token instanceof JWTPostAuthenticationToken) {
            $jwt = $token->getCredentials(); // Récupérer uniquement le JWT
            if (!$jwt) {
                // dd($jwt); // Afficher le jeton
                return $this->redirectToRoute('app_back_login');
            }
        }
        
        // Récupère le token de sécurité contenant les informations de l'utilisateur authentifié.
        $token = $this->security->getToken();
        // Vérifie si l'usurpation est en cours.
        if ($token instanceof SwitchUserToken) {
            $originalToken = $token->getOriginalToken(); // Récupère le token de l'usurpateur.
            $impersonatorUser = $originalToken->getUser(); // Récupère l'usurpateur.
            // dd($impersonatorUser);
        }
        
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(User::class, $this->getUser()->getId());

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
