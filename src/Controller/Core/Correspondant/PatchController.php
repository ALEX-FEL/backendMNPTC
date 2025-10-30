<?php

namespace App\Controller\Core\Correspondant;

use App\Entity\Core\Correspondant;
use App\Repository\Core\CategorieCorrespondantRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Correspondant")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CategorieCorrespondantRepository $categorieCorrespondantRepository,
    ) {}

    #[Route('/core/correspondant/{id<([1-9][0-9]*)>}', name: 'app_core_correspondant_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/correspondant/{id}',
        summary: 'Mettre à jour un correspondant',
        description: 'Modifie les informations d’un correspondant existant.',
        tags: ['Correspondant'],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom', type: 'string', example: 'Jean Dupont'),
                        new OA\Property(property: 'adresse', type: 'string', example: '15 Avenue de la République'),
                        new OA\Property(property: 'telephone', type: 'string', example: '0699887766'),
                        new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@newmail.com'),
                        new OA\Property(property: 'type', type: 'string', example: 'Particulier'),
                        new OA\Property(property: 'civilite', type: 'string', example: 'M.'),
                        new OA\Property(property: 'matricule', type: 'string', example: 'EMP-00231'),
                        new OA\Property(property: 'idCategorie', type: 'integer', example: 2)
                    ]
                )
            )
        ),
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Identifiant du correspondant à modifier',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Correspondant mis à jour avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Correspondant mis à jour avec succès.'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2025-03-01T10:20:00+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Correspondant non trouvé.'),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function update(Request $request, Correspondant $entity = null): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PatchCorrespondant');

        if (!$entity) {
            return $this->json(['code' => 404, 'message' => 'Correspondant non trouvé.'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        $this->functionService->validate($data);

        try {
            // 🔹 Si une nouvelle catégorie est passée
            if (!empty($data['idCategorie'])) {
                $categorie = $this->categorieCorrespondantRepository->find($data['idCategorie']);
                if (!$categorie) {
                    return $this->json(['code' => 404, 'message' => 'Catégorie non trouvée.'], 404);
                }
                $data['idCategorie'] = $categorie;
            }

            // 🔧 Mise à jour via CrudService
            $this->crudService->patchEntity($entity, $data);

            return $this->json([
                'code' => 200,
                'message' => 'Correspondant mis à jour avec succès.',
                'updatedAt' => $entity->getUpdatedAt()?->format('Y-m-d H:i:s'),
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['code' => 400, 'message' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}
