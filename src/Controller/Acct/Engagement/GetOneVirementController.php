<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class GetOneVirementController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private EngagementRepository $engagementRepository,
    ) {
    }

    #[Route('/acct/virement/{id<([1-9][0-9]*)>}', name: 'app_acct_virement_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/virement/{id}',
        summary: 'Retrieves a Virement resource.',
        tags: ['Engagement'],
        description: "Retrieves a Virement resource.",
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
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'compteDebite', type: 'integer', example: 521300),
                        new OA\Property(property: 'compteCredite', type: 'integer', example: 521400),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Engagement $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetEngagement');
        // Appeler le service pour récupérer l'entité Engagement
        // $data = $this->crudService->getEntity(Engagement::class, $entity->getId());
        $data = $this->crudService->getEntity(Engagement::class, $entity->getId());

        return $this->json($data, 200, [], ['groups' => 'Get:Virement']);
    }
}
