<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\DocumentTypeRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\TypePrestationRepository;
use App\Service\Projet\TacheBatchGenerationService;
use App\Service\Projet\TachePeriodiciteService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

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
        private DocumentTypeRepository $documentTypeRepository,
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
                        new OA\Property(property: 'documentType', type: 'integer', example: 1),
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
                        new OA\Property(property: 'documentType', type: 'integer', example: 1),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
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

            if (empty($data['dateDebut'])) {
                $data['dateDebut'] = (new \DateTime())->format('Y-m-d H:i:s');
            }
            if (!empty($data['livrable'])) {
                $projet = $this->livrableRepository->findProjet($data['livrable']);
                $data['projet'] = $projet ? $this->projetRepository->find($projet) : null;
                $data['livrable'] = $this->livrableRepository->find($data['livrable']);
            }

            if (!empty($data['dependance'])) {
                $data['dependance'] = $this->tacheRepository->find($data['dependance']);
            }

            if (!empty($data['responsable'])) {
                $data['responsable'] = $this->userRepository->find($data['responsable']);
            }
            if (!empty($data['documentType'])) {
                $data['documentType'] = $this->documentTypeRepository->find($data['documentType']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Tache']);
    }
 


#[Route('/projet2/tache/generer_periodique', name: 'app_projet_tache_generer_periodique', methods: ['POST'])]
public function genererPeriodicite(
    TachePeriodiciteService $tachePeriodiciteService,
    Request $request,
    Security $security
): Response {
    // 1. Vérification pour le Cron (prioritaire)
    if ($request->headers->get('X-Cron-Secret') === $_ENV['CRON_SECRET']) {
        $tachePeriodiciteService->genererTachesPeriodiques();
        return $this->json(['code' => 200, 'message' => 'Tâches générées (automatique).']);
    }

    // 2. Vérification pour les utilisateurs (JWT)
    if ($security->isGranted('ROLE_USER')) {
        $tachePeriodiciteService->genererTachesPeriodiques();
        return $this->json(['code' => 200, 'message' => 'Tâches générées (manuel).']);
    }

    // 3. Accès refusé par défaut
    return $this->json(['code' => 401, 'message' => 'Accès refusé.'], 401);
}




#[Route('/projet2/tache/generer_toutes_taches', name: 'app_projet_tache_generer_toutes_taches', methods: ['POST'])]
public function genererToutePeriodicite(
    TacheBatchGenerationService $TacheBatchGenerationService,
    Request $request,
    Security $security
): Response {
    // 1. Vérification pour le Cron (prioritaire)
    if ($request->headers->get('X-Cron-Secret') === $_ENV['CRON_SECRET']) {
        $TacheBatchGenerationService->genererToutesLesTaches();
        return $this->json(['code' => 200, 'message' => 'Tâches générées (automatique).']);
    }

    // 2. Vérification pour les utilisateurs (JWT)
    if ($security->isGranted('ROLE_USER')) {
        $TacheBatchGenerationService->genererToutesLesTaches();
        return $this->json(['code' => 200, 'message' => 'Tâches générées (manuel).']);
    }

    // 3. Accès refusé par défaut
    return $this->json(['code' => 401, 'message' => 'Accès refusé.'], 401);
}

}