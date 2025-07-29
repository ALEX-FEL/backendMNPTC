<?php

namespace App\Controller\Projet\Onglet;

use App\Entity\Projet\Onglet;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Onglet")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/projet/onglet/{id<([1-9][0-9]*)>}', name: 'app_projet_onglet_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/onglet/{id}',
        summary: 'Retrieves a Onglet resource.',
        tags: ['Onglet'],
        description: "Retrieves a Onglet resource.",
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
                        new OA\Property(property: 'modele', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Formulaire'),
                        new OA\Property(property: 'type', type: 'string', example: 'test'),
                        new OA\Property(
                            property: 'champFormulaire',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(
                                type: 'string'
                            ),
                            
                                example: [
                                    ['id' => '1', 'name' => 'datedebut', 'type' => 'calendar', 'label' => 'Date Debut'],
                                    ['id' => '2', 'name' => 'montanttth', 'type' => 'number', 'label' => 'montant TTH'],
                                ]  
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
    public function data(Onglet $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetOnglet');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(Onglet::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:Onglet']]);
    }
}
