<?php

namespace App\Controller\Acct\SoldeIni;

use App\Entity\Acct\SoldeIni;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "SoldeIni")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/soldeini/{id<([1-9][0-9]*)>}', name: 'app_acct_soldeini_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/soldeini/{id}',
        summary: 'Retrieves a SoldeIni resource.',
        tags: ['SoldeIni'],
        description: "Retrieves a SoldeIni resource.",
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
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'initialDebit', type: 'integer', example: 0),
                        new OA\Property(property: 'initialCredit', type: 'integer', example: 40000000),
                        new OA\Property(property: 'annee', type: 'integer', example: 2024),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(SoldeIni $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetSoldeIni');
        // Appeler le service pour récupérer les données
        $data = $this->crudService->getEntity(SoldeIni::class, $entity->getId());

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:SoldeIni']);
    }
}
