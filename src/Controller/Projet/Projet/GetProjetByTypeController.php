<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class GetProjetByTypeController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $ProjetRepository, // Injection du repository directement
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
    ) {
    }

    #[Route('/projet/projet/by/type', name: 'app_projet_projet_by_type', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/projet/by/type',
        summary: 'Retrieves All projet by Type.',
        tags: ['Projet'],
        description: "Retrieves the collection of Projet resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'year',
                in: 'query',
                required: false,
                description: 'Filter by the year.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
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
                                    new OA\Property(property: 'name', type: 'integer', example: 'Peojet XXX'),
                                    new OA\Property(property: 'budgetObjectif', type: 'string', example: 1500000),
                                    new OA\Property(property: 'projetAssocier', type: 'integer', example: 80),
                                    new OA\Property(property: 'marcheDcao', type: 'integer', example: 81),
                                    new OA\Property(property: 'client', type: 'integer', example: 200),
                                    new OA\Property(property: 'montant', type: 'integer', example: 1500000),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'duree', type: 'integer', example: 90),
                                    new OA\Property(property: 'ficheValidation', type: 'string', example: "/uploads/acct/achat/creation/uniqueid.pdf"),
                                    new OA\Property(property: 'gestionnaire', type: 'integer', example: 1),
                                    new OA\Property(property: 'delegue', type: 'integer', example: 354),
                                    new OA\Property(property: 'superviseur', type: 'integer', example: 345),
                                    new OA\Property(property: 'indicateur', type: 'integer', example: 1),
                                    new OA\Property(property: 'Programme', type: 'integer', example: 1),
                                    new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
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
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionProjet');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Projet::class, $request, ['search']);
        $data = $this->ProjetRepository->findAllProjetbyType($request);


        return $this->json($data, 200, [], ['groups' => ['GetCollection:Projet']]);
    }
}
