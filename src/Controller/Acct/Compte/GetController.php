<?php

namespace App\Controller\Acct\Compte;

use App\Entity\Acct\Compte;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Compte")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/compte/{id<([1-9][0-9]*)>}', name: 'app_acct_compte_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/compte/{id}',
        summary: 'Retrieves a Compte resource.',
        tags: ['Compte'],
        description: "Retrieves a Compte resource.",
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
                        new OA\Property(property: 'codeCpt', type: 'integer', example: '101300'),
                        new OA\Property(property: 'libelleCpt', type: 'string', example: 'CAPITAL SOCIAL'),
                        new OA\Property(property: 'classe', type: 'integer', example: 1),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'capital social versé amorti'),
                        new OA\Property(property: 'justificatif', type: 'string', example: '/uploads/acct/compte/creation/uniqueid.pdf', description: 'URL of the files'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Compte $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCompte');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(Compte::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:Compte']]);
    }
}
