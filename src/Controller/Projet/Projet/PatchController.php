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
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class PatchController extends AbstractController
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

    #[Route('/projet/projet/{id<([1-9][0-9]*)>}', name: 'app_projet_projet_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/projet/{id}',
        summary: 'Updates the Projet resource.',
        tags: ['Projet'],
        description: "Updates the Projet resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The entity ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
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
                            example: [1, 4, 8]
                        ),
                        new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'string', example: 1),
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
                        new OA\Property(
                            property: 'gestionnaireDelegue',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 4, 8]
                        ),
                        new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request, Projet $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchProjet');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, []);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);



        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion du ficheValidation
        if ($request->files->get('ficheValidation')) {
            // Supprimez l'ancien fichier s'il existe
            if ($entity->getFicheValidation()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getFicheValidation());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_core_directory'), $request->files->get('ficheValidation'));
            if ($filePath) {
                $data['ficheValidation'] = $this->getParameter('app_uploads_projet_core') . $filePath;
            }
        }
        // Mettre à jour l'entité avec les données reçues
        try {
            $dateDebut = new \DateTime($data['dateDebut']);
            $dateFin = new \DateTime($data['dateFin']);
            $data['duree'] = $dateFin->diff($dateDebut)->days;


            if (isset($data['superviseur'])) {
                $data['superviseur'] = $this->userRepository->find($data['superviseur']);
            }
            if (isset($data['groupeTravail'])) {
                $data['groupeTravail'] = $this->groupeTravailRepository->find($data['groupeTravail']);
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

            if (array_key_exists('gestionnaireDelegue', $data)) {
                $gestionnaireDelegue = trim($data['gestionnaireDelegue']); // Supprime les espaces

                if (isset($data['gestionnaireDelegue']) && $data['gestionnaireDelegue'] === '') {
                    $data['gestionnaireDelegue'] = 0;  // Force null si c'est une chaîne vide
                } elseif (is_string($gestionnaireDelegue)) {
                    $decoded = json_decode($gestionnaireDelegue, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['gestionnaireDelegue'] = $decoded;
                    } else {
                        if (str_contains($gestionnaireDelegue, ',')) {
                            $data['gestionnaireDelegue'] = array_map('intval', explode(',', $gestionnaireDelegue));
                        } else {
                            return $this->json(['code' => 400, 'message' => 'Le format de gestionnaireDelegue est invalide'], 400);
                        }
                    }
                }
            } else {
                $data['gestionnaireDelegue'] = 0;
            }






            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Projet']);
    }
}