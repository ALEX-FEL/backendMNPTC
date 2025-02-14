<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\TypePrestationRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private TacheRepository $TacheRepository, // Injection du repository directement
        private ProjetRepository $projetRepository,
        private LivrableRepository $livrableRepository,
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
    ) {
    }

    #[Route('/projet/tache', name: 'app_projet_tache_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/tache',
        summary: 'Creates a Tache resource.',
        tags: ['Tache'],
        description: "Creates a Tache resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 55),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dependance', type: 'integer', example: 1),
                        new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrreedd'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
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
                        new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 55),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dependance', type: 'integer', example: 1),
                        new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrreedd'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostTache');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);


        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        if ($request->files->get('justificatifAchevement')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_tache_directory'), $request->files->get('justificatifAchevement'));
            if ($filePath) {
                $data['justificatifAchevement'] = $this->getParameter('app_uploads_projet_tache') . $filePath;
            }
        }
        try {
            $entity = new Tache();
            $projet = $this->livrableRepository->findProjet($data['livrable']);
            $data['projet'] = $this->projetRepository->find($projet);
            $data['livrable'] = $this->livrableRepository->find($data['livrable']);
            $data['dependance'] = $this->tacheRepository->find($data['dependance']);
            $data['responsable'] = $this->userRepository->find($data['responsable']);
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Tache']);
    }
}