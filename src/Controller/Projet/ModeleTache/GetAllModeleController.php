<?php

namespace App\Controller\Projet\ModeleTache;

use App\Entity\Projet\ModeleTache;
use App\Repository\Projet\ListeTacheRepository;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Repository\Projet\ModeleTacheRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ModeleTache")]
class GetAllModeleController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ModeleTacheRepository $ModeleTacheRepository, // Injection du repository directement
        private TacheRepository $tacheRepository,
        private ListeTacheRepository $listeTacheRepository,
    ) {
    }

    #[Route('/projet/modele_tache_all', name: 'app_projet_modele_tache_all_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/modele_tache_all',
        summary: 'Retrieves the collection of ModeleTache resources.',
        tags: ['ModeleTache'],
        description: "Retrieves the collection of ModeleTache resources.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        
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
                                    new OA\Property(property: 'nomModele', type: 'string', example: 'test')
                                ]
                            )
                        ),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionModeleTache');

        // Appeler le service pour récupérer les données avec pagination et recherche
        // $data = $this->crudService->getCollectionEntity(ModeleTache::class, $request, ['search']);
        $data = $this->ModeleTacheRepository->findAllModeleTache();



        return $this->json($data, 200, [], ['groups' => ['GetCollection:ModeleTache']]);
    }
}
