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
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CategorieCorrespondantRepository $categorieRepository
    ) {}

    #[Route('/core/type-courrier', name: 'app_core_type_courrier_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/type-courrier',
        summary: 'Créer un type de courrier',
        description: 'Crée un nouveau type de courrier et le lie à une catégorie de correspondant.',
        tags: ['TypeCourrier'],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom', type: 'string', example: 'Courrier administratif'),
                        new OA\Property(property: 'type', type: 'string', example: 'Entrant'),
                        new OA\Property(property: 'idCategorie', type: 'integer', example: 2, description: 'ID de la catégorie associée')
                    ],
                    required: ['nom', 'type']
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Création réussie'),
            new OA\Response(response: 400, description: 'Requête invalide'),
            new OA\Response(response: 401, description: 'Accès non autorisé'),
        ]
    )]
    public function post(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostTypeCourrier');

        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['code' => 400, 'message' => 'Données invalides.'], 400);
        }

        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt', 'isDelete']);

        $typeCourrier = new TypeCourrier();

        if (!empty($data['idCategorie'])) {
            $categorie = $this->categorieRepository->find($data['idCategorie']);
            if (!$categorie) {
                return $this->json(['code' => 404, 'message' => 'Catégorie associée introuvable.'], 404);
            }
            $data['idCategorie'] = $categorie;
        }

        try {
            $typeCourrier = $this->crudService->postEntity($typeCourrier, $data);

            return $this->json($typeCourrier, 201, [], ['groups' => 'Get:TypeCourrier']);
        } catch (\Exception $e) {
            return $this->json([
                'code' => 500,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }
}
