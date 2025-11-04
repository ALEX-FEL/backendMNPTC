<?php

namespace App\Controller\Core\Reponse;

use App\Entity\Cour\Reponse;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reponse")]
class DeleteController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/reponse/{id<([1-9][0-9]*)>}', name: 'app_core_reponse_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/core/reponse/{id}',
        summary: 'Supprime une réponse (physique)',
        tags: ['Reponse'],
        description: "Supprime définitivement une réponse de la base de données.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Réponse supprimée avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 204),
                        new OA\Property(property: 'message', type: 'string', example: 'Réponse supprimée avec succès.'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Réponse non trouvée.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function delete(Reponse $entity): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'DeleteReponse');

        $this->crudService->deleteEntity(Reponse::class, $entity->getId());

        return $this->json(['code' => 204, 'message' => 'Réponse supprimée avec succès.'], 204);
    }
}