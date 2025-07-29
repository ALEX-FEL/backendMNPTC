<?php

namespace App\Controller\Projet\Livrable;

use App\Entity\Projet\Livrable;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\DocumentTypeRepository;
use App\Repository\Projet\GroupeTravailRepository;
use App\Repository\Projet\ModeleTacheRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Projet\LivrableRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Livrable")]
class GetLivrableController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private LivrableRepository $LivrableRepository, // Injection du repository directement
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
        private DocumentTypeRepository $documentRepository,
        private ModeleTacheRepository $modeleRepository,
        private GroupeTravailRepository $groupeTravailRepository,
    ) {
    }

    #[Route('/projet/livrable/by/projet', name: 'app_projet_livrable_by_projet', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/livrable/by/projet',
        summary: 'Retrieves All livrable by Projet.',
        tags: ['Livrable'],
        description: "Retrieves the collection of Livrable resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet',
                in: 'query',
                required: true,
                description: 'Filter by the projet.',
                schema: new OA\Schema(type: 'integer', default: NULL)
            ),
            new OA\Parameter(
            name: 'with_archives',
            in: 'query',
            required: false,
            description: 'Afficher aussi les tâches archivées ? true/false',
            schema: new OA\Schema(type: 'boolean', default: false)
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
                                    new OA\Property(property: 'projet', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomLivrable', type: 'string', example: "livrable 1"),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'responsable', type: 'string', example: 1),
                                    new OA\Property(property: 'modele', type: 'integer', example: 1),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionLivrable');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Livrable::class, $request, ['search']);
        $data = $this->LivrableRepository->findAllLivrablebyProjet($request);
        $compte = 42;
        // $data['User'] = $this->userRepository->finduserByType($compte);
        $projetId = $request->query->get('projet');
        if (!empty($projetId)) {
            $projetId = $this->projetRepository->find($projetId);
        }
        /* $data['User'] = $this->groupeTravailRepository->getMembresFromProjet($projetId);
        // $data['User'] = $this->groupeTravailRepository->getMembresFromProjet(projet);
        $data['dependance'] = $this->tacheRepository->findAllTache();
        $data['documentType'] = $this->documentRepository->findAllDocumentType();
        $data['modele'] = $this->modeleRepository->findAllModeleTache(); */


        return $this->json($data, 200, [], ['groups' => ['GetCollection:Livrable']]);
    }




    #[Route('/projet/livrable/archive/by/projet', name: 'app_projet_livrable_archive_by_projet', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/livrable/archive/by/projet',
        summary: 'Retrieves All Archive livrable by Projet.',
        tags: ['Livrable'],
        description: "Retrieves the collection of Livrable resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'projet',
                in: 'query',
                required: true,
                description: 'Filter by the projet.',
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
                                    new OA\Property(property: 'projet', type: 'integer', example: 1),
                                    new OA\Property(property: 'nomLivrable', type: 'string', example: "livrable 1"),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                                    new OA\Property(property: 'responsable', type: 'string', example: 1),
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
    public function data2(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionLivrable');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(Livrable::class, $request, ['search']);
        $data = $this->LivrableRepository->findAllArchiveLivrablebyProjet($request);
        $compte = 42;
        $data['User'] = $this->userRepository->finduserByType($compte);
        $data['dependance'] = $this->tacheRepository->findAllTache();
        $data['documentType'] = $this->documentRepository->findAllDocumentType();
        $data['modele'] = $this->modeleRepository->findAllModeleTache();


        return $this->json($data, 200, [], ['groups' => ['GetCollection:Livrable']]);
    }

}
