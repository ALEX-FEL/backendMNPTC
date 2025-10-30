<?php

namespace App\Controller\Core\TypeCourrier;

use App\Entity\Core\TypeCourrier;
use App\Repository\Core\CategorieCorrespondantRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "TypeCourrier")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CategorieCorrespondantRepository $categorieRepository
    ) {}

    #[Route('/core/type-courrier/{id<([1-9][0-9]*)>}', name: 'app_core_type_courrier_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/type-courrier/{id}',
        summary: 'Modifier un type de courrier',
        description: 'Met à jour les informations d’un type de courrier existant.',
        tags: ['TypeCourrier'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Identifiant du type de courrier à modifier',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom', type: 'string', example: 'Courrier confidentiel'),
                        new OA\Property(property: 'type', type: 'string', example: 'Sortant'),
                        new OA\Property(property: 'idCategorie', type: 'integer', example: 2, description: 'Nouvelle catégorie associée')
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Mise à jour réussie.'),
            new OA\Response(response: 404, description: 'Type de courrier non trouvé.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function patch(Request $request, TypeCourrier $entity = null): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchTypeCourrier');

        if (!$entity) {
            return $this->json(['code' => 404, 'message' => 'Type de courrier non trouvé.'], 404);
        }

        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['code' => 400, 'message' => 'Données invalides.'], 400);
        }

        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['id', 'createdAt', 'updatedAt', 'isDelete']);

        // 🔹 Si une catégorie est fournie, on vérifie qu’elle existe
        if (!empty($data['idCategorie'])) {
            $categorie = $this->categorieRepository->find($data['idCategorie']);
            if (!$categorie) {
                return $this->json(['code' => 404, 'message' => 'Catégorie associée introuvable.'], 404);
            }
            $data['idCategorie'] = $categorie;
        }

        try {
            $entity = $this->crudService->patchEntity($entity, $data);

            return $this->json($entity, 200, [], ['groups' => 'Get:TypeCourrier']);
        } catch (\Exception $e) {
            return $this->json([
                'code' => 500,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }
}
