<?php

namespace App\Controller\Projet\GroupeTravail;

use App\Entity\Projet\GroupeTravail;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "GroupeTravail")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/projet/groupe_travail/{id<([1-9][0-9]*)>}', name: 'app_projet_groupe_travail_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/groupe_travail/{id}',
        summary: 'Retrieves a GroupeTravail resource.',
        tags: ['GroupeTravail'],
        description: "Retrieves a GroupeTravail resource.",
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
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(GroupeTravail $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetGroupeTravail');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(GroupeTravail::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:GroupeTravail']]);
    }
}
