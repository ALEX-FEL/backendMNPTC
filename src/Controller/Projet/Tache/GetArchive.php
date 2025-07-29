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
class GetArchive extends AbstractController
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

    #[Route('/projet/archive', name: 'app_projet_archive_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/archive',
        summary: 'Retrieves the Archive resources.',
        tags: ['Tache'],
        description: "Retrieves the Archive resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet',
                in: 'query',
                required: false,
                description: 'Filter by the projet.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'livrable',
                in: 'query',
                required: false,
                description: 'Filter by the projet.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'The page number for pagination.',
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'The number of items per page. 0 to retrieve all.',
                schema: new OA\Schema(type: 'integer', default: 10)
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
                                    new OA\Property(property: 'projet', type: 'string', example: 'projet'),
                                    new OA\Property(property: 'livrable', type: 'string', example: 'projet'),
                                    new OA\Property(property: 'tache', type: 'string', example: 'tache'),
                                    new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file')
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
        $data = $this->TacheRepository->findArchive($request, ['search']);
        $data['projet'] = $this->projetRepository->findInfosProjet();

        return $this->json($data, 200, [], ['groups' => ['GetCollection:Tache']]);
    }


}
