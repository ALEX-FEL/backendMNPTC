<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Role;
use App\Repository\Core\RoleRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Repository\Core\DepartementRepository;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Role")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private RoleRepository $roleRepository,
    ) {
    }

    #[Route('/core/roles/{id<([1-9][0-9]*)>}', name: 'app_core_roles_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/roles/{id}',
        summary: 'Updates the Role resource.',
        tags: ['Role'],
        description: "Updates the Role resource.",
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
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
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
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request, Role $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchRole');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Si le champ 'name' est présent, effectuer la vérification d'unicité
        if (isset($data['name'])) {
            // Vérifier si l'entité existe déjà avec un autre 'name', en excluant l'entité actuelle par son ID
            $this->functionService->entityVerify(Role::class, ['name' => $data['name']], $entity->getId());
        }

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Mettre à jour l'entité avec les données reçues
        try {
            
            if (isset($data['posteSup'])) {
                $data['posteSup'] = $this->roleRepository->find($data['posteSup']);
            }
            if (isset($data['IdDepartement'])) {
                $data['IdDepartement'] = $this->departementRepository->find($data['IdDepartement']);
            }
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Role']);
    }
}