<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use App\Repository\Core\UserRepository;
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

#[OA\Tag(name: "User")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
        private ServiceRepository $serviceRepository,
        private RoleRepository $roleRepository,
        private CorrespondantRepository $correspondantRepository,
    ) {}

    #[Route('/core/user/{id<([1-9][0-9]*)>}', name: 'app_core_user_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/user/{id}',
        summary: 'Met à jour un utilisateur existant',
        tags: ['User'],
        description: "Met à jour les informations d'un utilisateur. Le mot de passe ne peut pas être modifié via cette route.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant de l\'utilisateur', schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'username', type: 'string', example: 'jdupont'),
                    new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@minepia.cm'),
                    new OA\Property(property: 'firstName', type: 'string', example: 'Jean'),
                    new OA\Property(property: 'lastName', type: 'string', example: 'Dupont'),
                    new OA\Property(property: 'phone', type: 'string', example: '237690123456'),
                    new OA\Property(property: 'idService', type: 'integer', example: 3),
                    new OA\Property(property: 'idRole', type: 'integer', example: 2),
                    new OA\Property(property: 'idCorrespondant', type: 'integer', example: 5),
                    new OA\Property(property: 'isActive', type: 'boolean', example: true),
                    new OA\Property(property: 'isVerified', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Utilisateur mis à jour avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Utilisateur mis à jour avec succès'),
                        new OA\Property(property: 'user', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'username', type: 'string', example: 'jdupont'),
                            new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@minepia.cm'),
                            new OA\Property(property: 'fullName', type: 'string', example: 'Jean Dupont'),
                            new OA\Property(property: 'service', type: 'string', example: 'Service Financier'),
                            new OA\Property(property: 'role', type: 'string', example: 'ROLE_ADMIN'),
                        ])
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Utilisateur non trouvé.'),
            new OA\Response(response: 400, description: 'Erreur de validation.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function update(Request $request, int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchUser');

        $user = $this->userRepository->find($id);

        if (!$user) {
            return $this->json(['code' => 404, 'message' => 'Utilisateur non trouvé.'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt', 'password']);

        try {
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
            }

            if (!empty($data['idCorrespondant'])) {
                $correspondant = $this->correspondantRepository->find($data['idCorrespondant']);
                if (!$correspondant) {
                    return $this->json(['code' => 404, 'message' => 'Correspondant introuvable.'], 404);
                }
                $data['idCorrespondant'] = $correspondant;
            }

            // 💾 Mise à jour
            $updatedUser = $this->crudService->patchEntity($user, $data);

            return $this->json([
                'message' => 'Utilisateur mis à jour avec succès',
                'user' => [
                    'id' => $updatedUser->getId(),
                    'username' => $updatedUser->getUsername(),
                    'email' => $updatedUser->getEmail(),
                    'fullName' => $updatedUser->getFullName(),
                    'phone' => $updatedUser->getPhone(),
                    'service' => $updatedUser->getIdService()?->getNom(),
                    'role' => $updatedUser->getIdRole()?->getNom(),
                    'isActive' => $updatedUser->isActive(),
                    'isVerified' => $updatedUser->isVerified(),
                    'updatedAt' => $updatedUser->getUpdatedAt()?->format('Y-m-d H:i:s'),
                ]
            ], 200);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}