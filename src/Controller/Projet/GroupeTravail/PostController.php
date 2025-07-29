<?php

namespace App\Controller\Projet\GroupeTravail;

use App\Entity\Projet\GroupeTravail;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "GroupeTravail")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/projet/groupe_travail', name: 'app_projet_groupe_travail_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/groupe_travail',
        summary: 'Creates a GroupeTravail resource.',
        tags: ['GroupeTravail'],
        description: "Creates a GroupeTravail resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'isAll', type: 'boolean', example: false),
                        new OA\Property(property: 'departement', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'membre',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 5, 8]
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'isAll', type: 'boolean', example: false),
                        new OA\Property(property: 'departement', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'membre',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 5, 8]
                        ),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostGroupeTravail');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new GroupeTravail();
            if (isset($data['departement'])) {
                $data['departement'] = $this->departementRepository->find($data['departement']);
            }

            
            if (array_key_exists('membre', $data)) {
                $membre = trim($data['membre']); // Supprime les espaces

                if (isset($data['membre']) && $data['membre'] === '') {
                    $data['membre'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($membre)) {
                    $decoded = json_decode($membre, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['membre'] = $decoded;
                    } else {
                        if (str_contains($membre, ',')) {
                            $data['membre'] = array_map('intval', explode(',', $membre));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de membre est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['membre'] = 0;
            }
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:GroupeTravail']);
    }
}