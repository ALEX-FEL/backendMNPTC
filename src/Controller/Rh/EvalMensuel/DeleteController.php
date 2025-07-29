<?php

namespace App\Controller\Rh\EvalMensuel;

use App\Entity\Rh\EvalMensuel;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "EvalMensuel")]
class DeleteController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/rh/eval_mensuel/{id<([1-9][0-9]*)>}', name: 'app_core_eval_mensuel_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/rh/eval_mensuel/{id}',
        summary: 'Removes the EvalMensuel resource.',
        tags: ['EvalMensuel'],
        description: "Removes the EvalMensuel resource.",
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
    public function data(EvalMensuel $entity): Response
    {

        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'DeleteEvalMensuel');

        // Utiliser le service pour supprimer l'utilisateur
        $this->crudService->deleteEntity(EvalMensuel::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json(['code' => 204, 'message' => 'Delete successfully.'], 204);
    }
}
