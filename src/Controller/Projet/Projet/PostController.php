<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\GroupeTravailRepository;
use App\Repository\Projet\ProgrammeRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\IndicateurRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
        private ProjetRepository $projetRepository,
        private ProgrammeRepository $programmeRepository,
        private IndicateurRepository $prestationRepository,
        private GroupeTravailRepository $groupeTravailRepository,
    ) {
    }

    #[Route('/projet/projet', name: 'app_projet_projet_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/projet',
        summary: 'Creates a Projet resource.',
        tags: ['Projet'],
        description: "Creates a Projet resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'name', type: 'string', example: 'Peojet XXX'),
                        new OA\Property(property: 'budgetObjectif', type: 'string', example: 1500000),
                        new OA\Property(property: 'projetAssocier', type: 'integer', example: 80),
                        new OA\Property(property: 'marcheDcao', type: 'integer', example: 81),
                        new OA\Property(property: 'client', type: 'integer', example: 200),
                        new OA\Property(property: 'montant', type: 'integer', example: 1500000),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'ficheValidation', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'gestionnaire', type: 'integer', example: 1),
                        new OA\Property(property: 'delegue', type: 'integer', example: 354),
                        new OA\Property(property: 'superviseur', type: 'integer', example: 345),
                        new OA\Property(property: 'indicateur', type: 'integer', example: 1),
                        new OA\Property(property: 'Programme', type: 'integer', example: 1),
                        new OA\Property(property: 'isProjetDCAO', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'gestionnaireDelegue',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 5, 8]
                        ),
                        new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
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
                        new OA\Property(property: 'name', type: 'string', example: 'Peojet XXX'),
                        new OA\Property(property: 'budgetObjectif', type: 'string', example: 1500000),
                        new OA\Property(property: 'projetAssocier', type: 'integer', example: 80),
                        new OA\Property(property: 'marcheDcao', type: 'integer', example: 81),
                        new OA\Property(property: 'client', type: 'integer', example: 200),
                        new OA\Property(property: 'montant', type: 'integer', example: 1500000),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'duree', type: 'integer', example: 90),
                        new OA\Property(property: 'ficheValidation', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'gestionnaire', type: 'integer', example: 1),
                        new OA\Property(property: 'delegue', type: 'integer', example: 354),
                        new OA\Property(property: 'superviseur', type: 'integer', example: 345),
                        new OA\Property(property: 'indicateur', type: 'integer', example: 1),
                        new OA\Property(property: 'Programme', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'gestionnaireDelegue',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 5, 8]
                        ),
                        new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostProjet');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['name']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);


        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);
        // dd($data);
        // Gestion du justificatif
        if ($request->files->get('ficheValidation')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_core_directory'), $request->files->get('ficheValidation'));
            if ($filePath) {
                $data['ficheValidation'] = $this->getParameter('app_uploads_projet_core') . $filePath;
            }
        }
        // Poster l'entité avec les données reçues
        try {
            $entity = new Projet();


            $dateDebut = new \DateTime($data['dateDebut']);
            $dateFin = new \DateTime($data['dateFin']);
            $data['duree'] = $dateFin->diff($dateDebut)->days;


            $data['isActif'] = 1;
            if (isset($data['superviseur'])) {
                $data['superviseur'] = $this->userRepository->find($data['superviseur']);
            }
            if (isset($data['groupeTravail'])) {
                $data['groupeTravail'] = $this->groupeTravailRepository->find($data['groupeTravail']);
            } else {
                $data['groupeTravail'] = $this->groupeTravailRepository->find(7); // ID par défaut
            }

            if (isset($data['gestionnaire'])) {
                $data['gestionnaire'] = $this->userRepository->find($data['gestionnaire']);
            }

            if (isset($data['delegue'])) {
                $data['delegue'] = $this->userRepository->find($data['delegue']);
            }

            if (isset($data['client'])) {
                $data['client'] = $this->userRepository->find($data['client']);
            }

            if (isset($data['projetAssocier'])) {
                $data['projetAssocier'] = $this->projetRepository->find($data['projetAssocier']);
            }

            if (isset($data['marcheDcao'])) {
                $data['marcheDcao'] = $this->projetRepository->find($data['marcheDcao']);
            }

            if (isset($data['Programme'])) {
                $data['Programme'] = $this->programmeRepository->find($data['Programme']);
            }

            if (isset($data['indicateur'])) {
                $data['indicateur'] = $this->prestationRepository->find($data['indicateur']);
            }

            if (isset($data['gestionnaireDelegue'])) {
                if (is_null($data['gestionnaireDelegue']) || empty($data['gestionnaireDelegue'])) {
                    $data['gestionnaireDelegue'] = 0;
                } elseif (is_string($data['gestionnaireDelegue'])) {
                    $decoded = json_decode($data['gestionnaireDelegue'], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['gestionnaireDelegue'] = $decoded;
                    } else {
                        // Si c'est pas du JSON, on tente de splitter sur les virgules au cas où
                        if (str_contains($data['gestionnaireDelegue'], ',')) {
                            $data['gestionnaireDelegue'] = array_map('intval', explode(',', $data['gestionnaireDelegue']));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de gestionnaireDelegue est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['gestionnaireDelegue'] = 0;
            }



            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Projet']);
    }
}