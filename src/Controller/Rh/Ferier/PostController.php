<?php

namespace App\Controller\Rh\Ferier;

use App\Entity\Rh\Ferier;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Ferier")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private FileService $fileService,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/rh/ferier', name: 'app_core_ferier_post', methods: ['POST'])]
    #[OA\Post(
        path: '/rh/ferier',
        summary: 'Creates a Ferier resource.',
        tags: ['Ferier'],
        description: "Creates a Ferier resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nomFerier', type: 'string', example: "Nouvelle année"),
                        new OA\Property(property: 'jourFerier', type: 'integer', example: 1),
                        new OA\Property(property: 'mois', type: 'integer', example: 1),
                        new OA\Property(property: 'annee', type: 'integer', example: 2025),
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
                        new OA\Property(property: 'nomFerier', type: 'string', example: "Nouvelle année"),
                        new OA\Property(property: 'jourFerier', type: 'integer', example: 1),
                        new OA\Property(property: 'mois', type: 'integer', example: 1),
                        new OA\Property(property: 'annee', type: 'integer', example: 2025),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostFerier');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new Ferier();
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Ferier']);
    }
}