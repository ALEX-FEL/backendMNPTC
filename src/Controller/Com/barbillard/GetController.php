<?php

namespace App\Controller\Com\barbillard;

use App\Entity\Com\barbillard;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "barbillard")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/com/barbillard/{id<([1-9][0-9]*)>}', name: 'app_com_barbillard_get', methods: ['GET'])]
    #[OA\Get(
        path: '/com/barbillard/{id}',
        summary: 'Retrieves a barbillard resource.',
        tags: ['barbillard'],
        description: "Retrieves a barbillard resource.",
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
                        new OA\Property(property: 'date', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'reference', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'objet', type: 'string', example: 'objet XXXX'),
                        new OA\Property(property: "typeDocument", type: "string", enum: ['Expédition', 'Constitution', 'Résolution', 'Note de Service', "Note d'information", 'Lettres circulaires', 'Communiqués', 'Lettres', 'Model de document', 'Pièces fiscales', 'Rapports'], example: "Expédition"),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(barbillard $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'Getbarbillard');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(barbillard::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:barbillard']]);
    }
}
