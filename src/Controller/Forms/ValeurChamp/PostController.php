<?php

namespace App\Controller\Forms\ValeurChamp;

use App\Entity\Forms\ValeurChamp;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Forms\ChampFormsRepository;
use App\Repository\Forms\ListeFormsRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "ValeurChamp")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private ProjetRepository $projetRepository,
        private ChampFormsRepository $champFormsRepository,
        private ListeFormsRepository $listeFormsRepository,
    ) {
    }

    #[Route('/forms/valeur_champ', name: 'app_forms_valeur_champ_post', methods: ['POST'])]
    #[OA\Post(
        path: '/forms/valeur_champ',
        summary: 'Creates a ValeurChamp resource.',
        tags: ['ValeurChamp'],
        description: "Creates a ValeurChamp resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'formulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'champFormulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'valeur', type: 'string', example: 'Valeur'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'formulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'champFormulaire', type: 'integer', example: 1),
                        new OA\Property(property: 'valeur', type: 'string', example: 'Valeur'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostValeurChamp');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new ValeurChamp();
            
            
            if (!empty($data['formulaire'])) {
                $data['formulaire'] = $this->listeFormsRepository->find($data['formulaire']);
            }
            if (!empty($data['champFormulaire'])) {
                $data['champFormulaire'] = $this->champFormsRepository->find($data['champFormulaire']);
            }
            
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:ValeurChamp']);
    }
}