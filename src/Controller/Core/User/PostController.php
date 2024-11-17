<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Security\AccessChecker;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PostController extends AbstractController
{
    private CrudService $crudService;
    private AccessChecker $accessChecker;
    private FunctionService $functionService;

    public function __construct(
        CrudService $crudService,
        AccessChecker $accessChecker,
        FunctionService $functionService,
    ) {
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
        $this->functionService = $functionService;
    }

    #[Route('/core/users', name: 'app_core_users_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/users',
        summary: 'Creates a User resource.',
        tags: ['User'],
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'username', type: 'string', example: 'username'),
                    new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                    new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                    new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                    new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                    new OA\Property(property: 'locale', type: 'string', example: 'en'),
                    new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                    new OA\Property(property: 'about', type: 'string', example: 'About')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'username'),
                        new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                        new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                        new OA\Property(property: 'locale', type: 'string', example: 'en'),
                        new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                        new OA\Property(property: 'about', type: 'string', example: 'About'),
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
        if (!$this->isGranted('ROLE_ADMIN') && !$this->accessChecker->access($this->getUser(), 'PatchUser')) {
            return $this->json(['error' => 'Error 403: Access denied.'], 403);
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Exclure certains champs non modifiables
        $excludedFields = ['password', 'roles', 'createdAt', 'updatedAt']; // Ajouter d'autres champs si nécessaire
        foreach ($excludedFields as $field) {
            if (array_key_exists($field, $data)) {
                unset($data[$field]);
            }
        }

        // Generate a random 10 character password
        $data['password'] = $this->functionService->generatePassword(); // doit etre transmis par mail a l'admin

        // Vérification si les données sont valides
        if (empty($data['username']) || empty($data['password']) || empty($data['lastName'])) {
            return $this->json(['error' => 'Error 400: Bad Request.'], 400);
        }

        // Poster l'entité avec les données reçues
        try {
            $entity = new User();
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Error 500: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:User']);
    }
}