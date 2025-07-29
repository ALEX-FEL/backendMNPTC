<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Acct\EngagementRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class GetControlePaieController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private EngagementRepository $engagementRepository,
        private UserRepository $userRepository,
        private CompteRepository $compteRepository,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/acct/controle_paie', name: 'app_acct_controle_paie_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/controle_paie',
        summary: 'Retrieves the collection of controle Engagement resources.',
        tags: ['Engagement'],
        description: "Retrieves the collection of Engagement resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'isPay',
                in: 'query',
                required: false,
                description: 'pay one.',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'year of the enregistrement.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                                    new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'tier', type: 'integer', example: 1),
                                    new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                                    new OA\Property(property: 'totalPaiements', type: 'integer', example: 10000),
                                    new OA\Property(property: 'totalRestant', type: 'integer', example: 10000),
                                    new OA\Property(property: 'journal', type: 'string', example: 1),
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionEngagement');

        // Récupération des données
        $data = $this->engagementRepository->findUnpayedEngageReport($request);
        if (!$data) {
            return $this->json(['error' => 'No engagements found.'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($data, Response::HTTP_OK, [], ['groups' => 'GetCollection:Engagement']);
    }
}

