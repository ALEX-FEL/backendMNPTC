<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Role;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\RoleRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Role")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private RoleRepository $roleRepository,
    ) {
    }

    #[Route('/core/roles', name: 'app_core_roles_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/roles',
        summary: 'Creates a Role resource.',
        tags: ['Role'],
        description: "Creates a Role resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'SDE'),
                    new OA\Property(property: 'description', type: 'string', example: 'Service de Developpement'),
                    new OA\Property(property: 'statut', type: 'string', example: 'Cadre'),
                    new OA\Property(property: 'isActif', type: 'boolean', example: true),
                    new OA\Property(property: 'IdDepartement', type: 'integer', example: 1),
                    new OA\Property(property: 'posteSup', type: 'integer', example: 1),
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
                        new OA\Property(property: 'name', type: 'string', example: 'SDE'),
                        new OA\Property(property: 'description', type: 'string', example: 'Service de Developpement'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Cadre'),
                        new OA\Property(property: 'isActif', type: 'boolean', example: true),
                        new OA\Property(property: 'IdDepartement', type: 'integer', example: 1),
                        new OA\Property(property: 'posteSup', type: 'integer', example: 1),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostRole');

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['name']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(Role::class, ['name' => $data['name']]);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new Role();
            
            if (isset($data['posteSup'])) {
                $data['posteSup'] = $this->roleRepository->find($data['posteSup']);
            }
            if (isset($data['IdDepartement'])) {
                $data['IdDepartement'] = $this->departementRepository->find($data['IdDepartement']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Role']);
    }
}