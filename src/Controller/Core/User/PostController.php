<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\RoleRepository;
use App\Repository\Core\CorrespondantRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[OA\Tag(name: "User")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ServiceRepository $serviceRepository,
        private RoleRepository $roleRepository,
        private CorrespondantRepository $correspondantRepository,
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    #[Route('/core/user', name: 'app_core_user_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/user',
        summary: 'Créer un nouvel utilisateur',
        tags: ['User'],
        description: "Crée un nouvel utilisateur avec hash du mot de passe et configuration initiale.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['username', 'email', 'password', 'lastName'],
                properties: [
                    new OA\Property(property: 'username', type: 'string', example: 'jdupont'),
                    new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@minepia.cm'),
                    new OA\Property(property: 'password', type: 'string', example: 'SecurePass123!'),
                    new OA\Property(property: 'firstName', type: 'string', example: 'Jean'),
                    new OA\Property(property: 'lastName', type: 'string', example: 'Dupont'),
                    new OA\Property(property: 'phone', type: 'string', example: '237690123456'),
                    new OA\Property(property: 'idService', type: 'integer', example: 3, description: 'ID du service'),
                    new OA\Property(property: 'idRole', type: 'integer', example: 1, description: 'ID du rôle (optionnel)', nullable: true),
                    new OA\Property(property: 'idCorrespondant', type: 'integer', example: 5, description: 'ID du correspondant (optionnel)'),
                    new OA\Property(property: 'isActive', type: 'boolean', example: true),
                    new OA\Property(property: 'isVerified', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Utilisateur créé avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'jdupont'),
                        new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@minepia.cm'),
                        new OA\Property(property: 'fullName', type: 'string', example: 'Jean Dupont'),
                        new OA\Property(property: 'isActive', type: 'boolean', example: true),
                        new OA\Property(property: 'isFirstLogin', type: 'boolean', example: true),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function data(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostUser');

        $data = json_decode($request->getContent(), true);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // 🔐 Hash du mot de passe
            if (empty($data['password'])) {
                return $this->json(['code' => 400, 'message' => 'Le mot de passe est requis.'], 400);
            }

            $user = new User();
            $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
            $data['password'] = $hashedPassword;

            // 🔹 Résolution des relations
            if (!empty($data['idService'])) {
                $service = $this->serviceRepository->find($data['idService']);
                if (!$service) {
                    return $this->json(['code' => 404, 'message' => 'Service introuvable.'], 404);
                }
                $data['idService'] = $service;
            }

            if (!empty($data['idRole'])) {
                $role = $this->roleRepository->find($data['idRole']);
                if (!$role) {
                    return $this->json(['code' => 404, 'message' => 'Rôle introuvable.'], 404);
                }
                $data['idRole'] = $role;
            } else {
                $data['idRole'] = null;
            }

            if (!empty($data['idCorrespondant'])) {
                $correspondant = $this->correspondantRepository->find($data['idCorrespondant']);
                if (!$correspondant) {
                    return $this->json(['code' => 404, 'message' => 'Correspondant introuvable.'], 404);
                }
                $data['idCorrespondant'] = $correspondant;
            }

            // 🔹 Configuration par défaut
            $data['isFirstLogin'] = true;

            // 💾 Sauvegarde
            $user = $this->crudService->postEntity($user, $data);

            return $this->json([
                'id' => $user->getId(),
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'fullName' => $user->getFullName(),
                'isActive' => $user->isActive(),
                'isFirstLogin' => $user->isFirstLogin(),
                'service' => $user->getIdService()?->getNom(),
                'role' => $user->getIdRole()?->getNom(),
                'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
            ], 201);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}