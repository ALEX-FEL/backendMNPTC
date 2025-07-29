<?php

namespace App\Controller\Dcao\DepouillementMarche;

use App\Entity\Dcao\DepouillementMarche;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "DepouillementMarche")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/dcao/depouillement_marche/{id<([1-9][0-9]*)>}', name: 'app_dcao_depouillement_marche_get', methods: ['GET'])]
    #[OA\Get(
        path: '/dcao/depouillement_marche/{id}',
        summary: 'Retrieves a DepouillementMarche resource.',
        tags: ['DepouillementMarche'],
        description: "Retrieves a DepouillementMarche resource.",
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
                        new OA\Property(property: 'marcheValide', type: 'integer', example: 1),
                        new OA\Property(property: 'soumissionnaire', type: 'integer', example: 1),
                        new OA\Property(property: 'dateDepouillement', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'commentaireOffre', type: 'string', example: 'Commentaire XXXX'),
                        new OA\Property(property: 'noteTechnique', type: 'float', example: 10),
                        new OA\Property(property: 'classementTechnique', type: 'string', example: 'Classement'),
                        new OA\Property(property: 'montantTtcRabais', type: 'integer', example: 1000),
                        new OA\Property(property: 'montantHtRabais', type: 'integer', example: 1000),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(DepouillementMarche $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetProjetDcao');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(DepouillementMarche::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:DepouillementMarche']]);
    }
}
