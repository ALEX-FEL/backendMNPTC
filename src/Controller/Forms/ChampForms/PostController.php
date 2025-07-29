<?php

namespace App\Controller\Forms\ChampForms;

use App\Entity\Forms\ChampForms;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Forms\ChampFormsRepository;
use App\Repository\Forms\ListeFormsRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ChampForms")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private ListeFormsRepository $listeFormsRepository,
        private ChampFormsRepository $champFormsRepository,
    ) {
    }

    #[Route('/forms/champ_forms', name: 'app_forms_champ_forms_post', methods: ['POST'])]
    #[OA\Post(
        path: '/forms/champ_forms',
        summary: 'Creates a ChampForms resource.',
        tags: ['ChampForms'],
        description: "Creates a ChampForms resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'formulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'name'),
                        new OA\Property(property: 'label', type: 'string', example: 'Nom du Champs'),
                        new OA\Property(
                            property: 'type',
                            type: 'string',
                            enum: ['text', 'number', 'date', 'select', 'select_multiple', 'relation', 'relation_multiple', 'file'],
                            example: 'text'
                        ),
                        new OA\Property(
                            property: 'RelatedTo',
                            type: 'string',
                            enum: ['Personnel', 'Projet', 'Departement'],
                            example: 'Personnel'
                        ),
                        new OA\Property(property: 'isObligatoire', type: 'boolean', example: false),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'options',
                            type: 'array',
                            items: new OA\Items(type: 'string'),
                            example: ["Choix 1", "Choix 2", "Choix 3"]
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
                        new OA\Property(property: 'formulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'name'),
                        new OA\Property(property: 'label', type: 'string', example: 'Nom du Champs'),
                        new OA\Property(property: 'type', type: 'string', example: 'texte'),
                        new OA\Property(property: 'RelatedTo', type: 'string', example: 'Personnel'),
                        new OA\Property(property: 'isObligatoire', type: 'boolean', example: false),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'options',
                            type: 'array',
                            items: new OA\Items(type: 'string'),
                            example: ["Choix 1", "Choix 2", "Choix 3"]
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostChampForms');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new ChampForms();

            if (!empty($data['RelatedTo'])) {
                $validRelatedTo = ['Personnel', 'Projet', 'Departement'];
            
                if (!in_array($data['RelatedTo'], $validRelatedTo)) {
                    return $this->json([
                        'code' => 400,
                        'message' => "Le champ RelatedTo doit être 'Personnel', 'Projet' ou 'Departement'"
                    ], 400);
                }
            }

            $allowedTypes = [
                'text',
                'number',
                'date',
                'select',
                'select_multiple',
                'relation',
                'relation_multiple',
                'file',
            ];
            
            if (!empty($data['type']) && !in_array($data['type'], $allowedTypes, true)) {
                return $this->json([
                    'code' => 400,
                    'message' => "Le type fourni n'est pas valide. Types acceptés : " . implode(', ', $allowedTypes)
                ], 400);
            }

            if (!empty($data['formulaire']) && !empty($data['numeroOrdre'])) {
                $existing = $this->champFormsRepository->findOneBy([
                    'formulaire' => $data['formulaire'],
                    'numeroOrdre' => $data['numeroOrdre']
                ]);
            
                if ($existing) {
                    return $this->json([
                        'code' => 400,
                        'message' => 'Ce numéro d\'ordre est déjà utilisé pour ce formulaire.'
                    ], 400);
                }
            }
            
            if (!empty($data['formulaire'])) {
                $data['formulaire'] = $this->listeFormsRepository->find($data['formulaire']);
            }

            if (array_key_exists('options', $data)) {
                $options = trim($data['options']); // Supprime les espaces

                if (isset($data['options']) && $data['options'] === '') {
                    $data['options'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($options)) {
                    $decoded = json_decode($options, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['options'] = $decoded;
                    } else {
                        if (str_contains($options, ',')) {
                            $data['options'] = array_map('trim', explode(',', $options));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de options est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['options'] = 0;
            }
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:ChampForms']);
    }
}