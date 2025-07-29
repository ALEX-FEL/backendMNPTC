<?php

namespace App\Controller\Projet\Onglet;

use App\Entity\Projet\Onglet;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ModeleTacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Onglet")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private ModeleTacheRepository $modeleRepository,
    ) {
    }

    #[Route('/projet/onglet', name: 'app_projet_onglet_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/onglet',
        summary: 'Creates a Onglet resource.',
        tags: ['Onglet'],
        description: "Creates a Onglet resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'modele', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'type', type: 'string', example: 'test'),
                        new OA\Property(
                            property: 'champFormulaire',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(
                                type: 'string'
                            ),
                            
                                example: [
                                    ['id' => '1', 'name' => 'datedebut', 'type' => 'calendar', 'label' => 'Date Debut'],
                                    ['id' => '2', 'name' => 'montanttth', 'type' => 'number', 'label' => 'montant TTH'],
                                ]   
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
                        new OA\Property(property: 'modele', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Formulaire'),
                        new OA\Property(property: 'type', type: 'string', example: 'test'),
                        new OA\Property(
                            property: 'champFormulaire',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(
                                type: 'string'
                            ),
                            
                                example: [
                                    ['id' => '1', 'name' => 'datedebut', 'type' => 'calendar', 'label' => 'Date Debut'],
                                    ['id' => '2', 'name' => 'montanttth', 'type' => 'number', 'label' => 'montant TTH'],
                                ]  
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostOnglet');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new Onglet();
            if (isset($data['modele'])) {
                $data['modele'] = $this->modeleRepository->find($data['modele']);
            }

            
            if (isset($data['champFormulaire'])) {
                $champFormulaire = $data['champFormulaire'];

                // Si c’est une chaîne vide
                if (is_string($champFormulaire) && trim($champFormulaire) === '') {
                    $data['champFormulaire'] = null;
                }
                // Si c’est une chaîne JSON
                elseif (is_string($champFormulaire)) {
                    $decoded = json_decode($champFormulaire, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $champFormulaire = $decoded;
                    } else {
                        return $this->json([
                            'code' => 400,
                            'message' => 'Le champ champFormulaire doit être un JSON valide ou un tableau d\'objets.'
                        ], 400);
                    }
                }

                // Validation de la structure finale, qu'importe l'origine (JSON ou array direct)
                if (is_array($champFormulaire)) {
                    foreach ($champFormulaire as $index => $item) {
                        if (
                            !is_array($item) ||
                            !isset($item['name'], $item['type'], $item['label']) ||
                            !is_string($item['name']) ||
                            !is_string($item['type']) ||
                            !is_string($item['label'])
                        ) {
                            return $this->json([
                                'code' => 400,
                                'message' => "L'élément champFormulaire à l'index $index doit contenir les clés 'name', 'type' et 'label', toutes de type string."
                            ], 400);
                        }
                    }

                    $data['champFormulaire'] = $champFormulaire;
                }
            } else {
                $data['champFormulaire'] = null;
            }
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Onglet']);
    }
}