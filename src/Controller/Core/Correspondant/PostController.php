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
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CategorieCorrespondantRepository $categorieCorrespondantRepository
    ) {}

    #[Route('/core/correspondant', name: 'app_core_correspondant_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/correspondant',
        summary: 'Créer un correspondant',
        description: 'Crée un nouveau correspondant et associe éventuellement à une catégorie existante.',
        tags: ['Correspondant'],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['nom'],
                    properties: [
                        new OA\Property(property: 'nom', type: 'string', example: 'Jean Dupont'),
                        new OA\Property(property: 'adresse', type: 'string', example: '10 Rue des Lilas, Paris'),
                        new OA\Property(property: 'telephone', type: 'string', example: '0612345678'),
                        new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@example.com'),
                        new OA\Property(property: 'type', type: 'string', example: 'Particulier'),
                        new OA\Property(property: 'civilite', type: 'string', example: 'M.'),
                        new OA\Property(property: 'matricule', type: 'string', example: 'EMP-00231'),
                        new OA\Property(property: 'idCategorie', type: 'integer', example: 3)
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Correspondant créé avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 12),
                        new OA\Property(property: 'nom', type: 'string', example: 'Jean Dupont'),
                        new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@example.com'),
                        new OA\Property(property: 'telephone', type: 'string', example: '0612345678'),
                        new OA\Property(property: 'categorie', type: 'string', example: 'Particulier'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function create(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PostCorrespondant');

        $data = json_decode($request->getContent(), true) ?? [];
        $this->functionService->validate($data);

        try {
            // ✅ SOLUTION : Convertir les chaînes vides en null AVANT le traitement
            $data = $this->sanitizeData($data);

            $correspondant = new Correspondant();

            // 🔹 Association à une catégorie si elle existe
            if (!empty($data['idCategorie'])) {
                $categorie = $this->categorieCorrespondantRepository->find($data['idCategorie']);
                if (!$categorie) {
                    return $this->json(['code' => 404, 'message' => 'Catégorie non trouvée.'], 404);
                }
                $data['idCategorie'] = $categorie;
            }
 
            $correspondant = $this->crudService->postEntity($correspondant, $data);

            return $this->json($correspondant, 201, [], ['groups' => 'Get:Correspondant']);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['code' => 400, 'message' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ✅ Convertit les chaînes vides en null
     */
    private function sanitizeData(array $data): array
    {
        $fieldsToSanitize = ['adresse', 'telephone', 'email', 'type', 'civilite', 'matricule'];

        foreach ($fieldsToSanitize as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        return $data;
    }
}