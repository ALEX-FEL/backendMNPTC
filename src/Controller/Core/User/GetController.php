<?php

namespace App\Controller\Core\User;

use App\Repository\Core\UserRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class GetController extends AbstractController
{
    public function __construct(
        private UserRepository $userRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/user/{id}', name: 'app_core_user_get', methods: ['GET'], requirements: ['id' => '\d+'])]  // ✅ Ajout de requirements
    #[OA\Get(
        path: '/core/user/{id}',
        summary: 'Récupérer un utilisateur par son ID',
        tags: ['User'],
        description: "Retourne les détails complets d'un utilisateur, incluant son service, rôle et correspondant.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de l\'utilisateur à récupérer',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Utilisateur récupéré avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'jdupont'),
                        new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@minepia.cm'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'Jean'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Dupont'),
                        new OA\Property(property: 'fullName', type: 'string', example: 'Jean Dupont'),
                        new OA\Property(property: 'phone', type: 'string', example: '237690123456'),
                        new OA\Property(property: 'isActive', type: 'boolean', example: true),
                        new OA\Property(property: 'isVerified', type: 'boolean', example: true),
                        new OA\Property(property: 'isFirstLogin', type: 'boolean', example: false),
                        new OA\Property(property: 'idService', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 3),
                            new OA\Property(property: 'nom', type: 'string', example: 'Service Financier'),
                            new OA\Property(property: 'sigle', type: 'string', example: 'SF'),
                        ]),
                        new OA\Property(property: 'idRole', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 2),
                            new OA\Property(property: 'nom', type: 'string', example: 'ROLE_ADMIN'),
                            new OA\Property(property: 'description', type: 'string', example: 'Administrateur système'),
                        ]),
                        new OA\Property(property: 'idCorrespondant', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 5),
                            new OA\Property(property: 'nom', type: 'string', example: 'Jean Dupont'),
                        ]),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Utilisateur non trouvé.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function show(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetUser');

        $user = $this->userRepository->find($id);

        if (!$user) {
            return $this->json(['code' => 404, 'message' => 'Utilisateur non trouvé.'], 404);
        }

        $responseData = [
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'fullName' => $user->getFullName(),
            'phone' => $user->getPhone(),
            'isActive' => $user->isActive(),
            'isVerified' => $user->isVerified(),
            'isFirstLogin' => $user->isFirstLogin(),
            'idService' => $user->getIdService() ? [
                'id' => $user->getIdService()->getId(),
                'nom' => $user->getIdService()->getNom(),
                'sigle' => $user->getIdService()->getSigle(),
            ] : null,
            'idRole' => $user->getIdRole() ? [
                'id' => $user->getIdRole()->getId(),
                'nom' => $user->getIdRole()->getNom(),
                'description' => $user->getIdRole()->getDescription(),
            ] : null,
            'idCorrespondant' => $user->getIdCorrespondant() ? [
                'id' => $user->getIdCorrespondant()->getId(),
                'nom' => $user->getIdCorrespondant()->getNom(),
            ] : null,
            'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $user->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];

        return $this->json($responseData, 200);
    }
}