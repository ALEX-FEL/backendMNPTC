<?php

namespace App\Controller\Projet\ListeTache;

use App\Entity\Projet\ListeTache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\GroupeTravailRepository;
use App\Repository\Projet\ModeleTacheRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\TypePrestationRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ListeTache")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
        private UserRepository $userRepository,
        private GroupeTravailRepository $groupe_travail,
        private ModeleTacheRepository $modele,
    ) {
    }

    #[Route('/projet/liste_tache/{id<([1-9][0-9]*)>}', name: 'app_projet_liste_tache_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/liste_tache/{id}',
        summary: 'Updates the ListeTache resource.',
        tags: ['ListeTache'],
        description: "Updates the ListeTache resource.",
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
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'modele', type: 'integer', example: 1),
                        new OA\Property(property: 'nomTache', type: 'string', example: 'test'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 1),
                        new OA\Property(property: 'periodicite', type: 'string', example: 'jour'),
                        new OA\Property(property: 'isAll', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'groupe',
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
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'modele', type: 'integer', example: 1),
                        new OA\Property(property: 'nomTache', type: 'string', example: 'test'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 1),
                        new OA\Property(property: 'periodicite', type: 'string', example: 'jour'),
                        new OA\Property(property: 'isAll', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'groupe',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 5, 8]
                        ),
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
    public function data(Request $request, ListeTache $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchListeTache');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Mettre à jour l'entité avec les données reçues
        try {
            if (!empty($data['responsable'])) {
                $data['responsable'] = $this->userRepository->find($data['responsable']);
            }
            if (!empty($data['modele'])) {
                $data['modele'] = $this->modele->find($data['modele']);
            }
            if (array_key_exists('groupe', $data)) {
                $groupe = trim($data['groupe']); // Supprime les espaces

                if (isset($data['groupe']) && $data['groupe'] === '') {
                    $data['groupe'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($groupe)) {
                    $decoded = json_decode($groupe, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['groupe'] = $decoded;
                    } else {
                        if (str_contains($groupe, ',')) {
                            $data['groupe'] = array_map('intval', explode(',', $groupe));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de groupe est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['groupe'] = 0;
            }
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:ListeTache']);
    }
}