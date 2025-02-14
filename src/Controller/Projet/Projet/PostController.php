<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProgrammeRepository;
use App\Repository\Projet\ProjetRepository;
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
        private TypePrestationRepository $prestationRepository,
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
                        new OA\Property(property: 'typePrestation', type: 'integer', example: 1),
                        new OA\Property(property: 'Programme', type: 'integer', example: 1),
                        new OA\Property(property: 'isProjetDCAO', type: 'boolean', example: false),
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
                        new OA\Property(property: 'typePrestation', type: 'integer', example: 1),
                        new OA\Property(property: 'Programme', type: 'integer', example: 1),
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

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(Projet::class, ['name' => $data['name']]);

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
            $data['superviseur'] = $this->userRepository->find($data['superviseur']);
            $data['gestionnaire'] = $this->userRepository->find($data['gestionnaire']);
            $data['delegue'] = $this->userRepository->find($data['delegue']);
            $data['client'] = $this->userRepository->find($data['client']);
            $data['projetAssocier'] = $this->projetRepository->find($data['projetAssocier']);
            $data['marcheDcao'] = $this->projetRepository->find($data['marcheDcao']);
            $data['Programme'] = $this->programmeRepository->find($data['Programme']);
            $data['typePrestation'] = $this->prestationRepository->find($data['typePrestation']);
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Projet']);
    }
}