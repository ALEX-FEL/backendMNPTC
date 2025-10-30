<?php

namespace App\Controller\Core\Courrier;

use App\Entity\Cour\Courrier;
use App\Repository\Core\UserRepository;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\CorrespondantRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use App\Service\Cour\CourrierService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class DeleteController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CourrierService $courrierService,
        private UserRepository $userRepository,
        private ServiceRepository $serviceRepository,
        private CorrespondantRepository $correspondantRepository,
    ) {
    }

    #[Route('/core/courrier/{id<([1-9][0-9]*)>}', name: 'app_core_courrier_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/core/courrier/{id}',
        summary: 'Removes the courrier resource.',
        tags: ['CourrierArrive'],
        description: "Removes the Account resource.",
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
                response: 204,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Delete successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 204, description: 'Success 204: No Content'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Courrier $entity): Response
    {

        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'DeleteActualite');

        // Utiliser le service pour supprimer l'utilisateur
        $this->crudService->deleteEntity(Courrier::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json(['code' => 204, 'message' => 'Delete successfully.'], 204);
    }
}
