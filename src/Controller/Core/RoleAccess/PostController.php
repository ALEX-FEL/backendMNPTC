<?php

namespace App\Controller\Core\RoleAccess;

use App\Entity\Core\RoleAccess;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Repository\Core\AccessRepository;
use App\Repository\Core\RoleRepository;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "RoleAccess")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private RoleRepository $roleRepository,
        private AccessRepository $accessRepository,
    ) {
    }

    #[Route('/core/role_access', name: 'app_core_role_access_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/role_access',
        summary: 'Creates a RoleAccess resource.',
        tags: ['RoleAccess'],
        description: "Creates a RoleAccess resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'role', type: 'integer', example: 1),
                    new OA\Property(property: 'access', type: 'integer', example: 1),
                    new OA\Property(property: 'ajout', type: 'boolean', example: false),
                    new OA\Property(property: 'edition', type: 'boolean', example: false),
                    new OA\Property(property: 'suppression', type: 'boolean', example: false),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 4),
                        new OA\Property(property: 'role', type: 'string', example: 'SDE'),
                        new OA\Property(property: 'access', type: 'string', example: 'Tresorerie'),
                        new OA\Property(property: 'ajout', type: 'boolean', example: false),
                        new OA\Property(property: 'edition', type: 'boolean', example: false),
                        new OA\Property(property: 'suppression', type: 'boolean', example: false),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostRoleAccess');

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new RoleAccess();
            $data['role'] = $this->roleRepository->find($data['role']);
            $data['access'] = $this->accessRepository->find($data['access']);
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:RoleAccess']);
    }
}