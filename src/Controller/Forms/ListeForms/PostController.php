<?php

namespace App\Controller\Forms\ListeForms;

use App\Entity\Forms\ListeForms;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ListeForms")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/forms/liste_forms', name: 'app_forms_liste_forms_post', methods: ['POST'])]
    #[OA\Post(
        path: '/forms/liste_forms',
        summary: 'Creates a ListeForms resource.',
        tags: ['ListeForms'],
        description: "Creates a ListeForms resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nom', type: 'string', example: 'name'),
                        new OA\Property(property: 'description', type: 'string', example: 'Description XXX'),
                        new OA\Property(property: 'categorie', type: 'string', example: 'RH'),
                        new OA\Property(property: 'projet', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'Approbateurs',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1,2,3]
                        ),
                        new OA\Property(
                            property: 'Validateurs',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1,2,3]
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
                        new OA\Property(property: 'nom', type: 'string', example: 'name'),
                        new OA\Property(property: 'description', type: 'string', example: 'Description XXX'),
                        new OA\Property(property: 'categorie', type: 'string', example: 'RH'),
                        new OA\Property(property: 'projet', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'Approbateurs',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1,2,3]
                        ),
                        new OA\Property(
                            property: 'Validateurs',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1,2,3]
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostListeForms');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new ListeForms();
            
            if (!empty($data['projet'])) {
                $data['projet'] = $this->projetRepository->find($data['projet']);
            }
            if (array_key_exists('Approbateurs', $data)) {
                $Approbateurs = trim($data['Approbateurs']); // Supprime les espaces

                if (isset($data['Approbateurs']) && $data['Approbateurs'] === '') {
                    $data['Approbateurs'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($Approbateurs)) {
                    $decoded = json_decode($Approbateurs, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['Approbateurs'] = $decoded;
                    } else {
                        if (str_contains($Approbateurs, ',')) {
                            $data['Approbateurs'] = array_map('intval', explode(',', $Approbateurs));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de Approbateurs est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['Approbateurs'] = 0;
            }
            
            if (array_key_exists('Validateurs', $data)) {
                $Validateurs = trim($data['Validateurs']); // Supprime les espaces

                if (isset($data['Validateurs']) && $data['Validateurs'] === '') {
                    $data['Validateurs'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($Validateurs)) {
                    $decoded = json_decode($Validateurs, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['Validateurs'] = $decoded;
                    } else {
                        if (str_contains($Validateurs, ',')) {
                            $data['Validateurs'] = array_map('intval', explode(',', $Validateurs));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de Validateurs est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['Validateurs'] = 0;
            }
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:ListeForms']);
    }
}