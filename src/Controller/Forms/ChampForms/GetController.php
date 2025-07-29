<?php

namespace App\Controller\Forms\ChampForms;

use App\Entity\Forms\ChampForms;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ChampForms")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/forms/champ_forms/{id<([1-9][0-9]*)>}', name: 'app_forms_champ_forms_get', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/champ_forms/{id}',
        summary: 'Retrieves a ChampForms resource.',
        tags: ['ChampForms'],
        description: "Retrieves a ChampForms resource.",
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
                        new OA\Property(property: 'formulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'name'),
                        new OA\Property(property: 'label', type: 'string', example: 'Nom du Champs'),
                        new OA\Property(property: 'type', type: 'string', example: 'texte'),
                        new OA\Property(property: 'RelatedTo', type: 'string', example: 'Personnel'),
                        new OA\Property(property: 'isObligatoire', type: 'boolean', example: false),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'options',
                            type: 'array',
                            items: new OA\Items(type: 'string'),
                            example: ["Choix 1", "Choix 2", "Choix 3"]
                        ),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(ChampForms $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetChampForms');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(ChampForms::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:ChampForms']]);
    }
}
