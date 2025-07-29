<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\DocumentTypeRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Projet\TacheRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class GetByStatutController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private TacheRepository $TacheRepository, // Injection du repository directement
        private ProjetRepository $projetRepository,
        private LivrableRepository $livrableRepository,
        private UserRepository $userRepository,
        private DocumentTypeRepository $documentRepository,
    ) {
    }

    #[Route('/projet/tache_by_statut', name: 'app_projet_tache_by_statut', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache_by_statut',
        summary: 'Retrieves the collection of Tache resources.',
        tags: ['Tache'],
        description: "Retrieves the collection of Tache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet',
                in: 'query',
                required: false,
                description: 'Filter by the projet.',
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
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'responsable', type: 'integer', example: 55),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dependance', type: 'integer', example: 1),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                                    new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                                    new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrre edd'),
                                    new OA\Property(property: 'livrable', type: 'integer', example: 1),
                                    new OA\Property(property: 'documentType', type: 'integer', example: 1),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2020-01-09T12:35:32+00:00')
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Tache::class, $request, ['search']);
        $data = $this->TacheRepository->findAllTacheGroupedByStatut($request);

        return $this->json($data, 200, [], ['groups' => ['GetCollection:Tache']]);
    }


    
    #[Route('/projet/tache_by_projet', name: 'app_projet_tache_by_projet', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache_by_projet',
        summary: 'Retrieves the Tache resources by projet.',
        tags: ['Tache'],
        description: "Retrieves the Tache resources by projet.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet',
                in: 'query',
                required: false,
                description: 'Filter by the projet.',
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
                                    new OA\Property(property: 'nomLivrable', type: 'string', example: 'Livrable 1'),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'Tache 1'),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé')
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
    public function data2(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionTache');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Tache::class, $request, ['search']);
        $projetId = $request->query->get('projet');
        $data2 = $this->TacheRepository->findtacheByProjet($projetId);

        return $this->json($data2, 200, [], ['groups' => ['GetCollection:Tache']]);
    }


}
