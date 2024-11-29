<?php

namespace App\Controller\Core\User;

use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Security\AccessChecker;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class GeneratePassword extends AbstractController
{
    private CrudService $crudService;
    private AccessChecker $accessChecker;
    private FunctionService $functionService;

    public function __construct(
        crudService $crudService,
        AccessChecker $accessChecker,
        FunctionService $functionService,
    ) {
        $this->crudService = $crudService;
        $this->accessChecker = $accessChecker;
        $this->functionService = $functionService;
    }

    #[Route('/core/users/generate-password/{id<([1-9][0-9]*)>}', name: 'app_core_users_generate_password', methods: ['GET'])]
    #[OA\Get(
        path: '/core/users/generate-password/{id}',
        summary: 'Generate password.',
        tags: ['User'],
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
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Password generate successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(User $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $user = $this->getUser();
        $this->accessChecker->checker($user, $this->isGranted('ROLE_ADMIN'), 'GeneratePasswordUser');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Generate a random 10 character password
        $data['password'] = $this->functionService->generatePassword(); // doit etre transmis par mail a l'admin
        
        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->alloweFields($data, ['password']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $entity->setFirstLogin(true);
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => '200', 'message' => 'Password generate successfully.'], 200);
    }
}
