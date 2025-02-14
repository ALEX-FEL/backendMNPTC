<?php

namespace App\Controller\Projet\Programme;

use App\Entity\Projet\Programme;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Programme")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/projet/programme', name: 'app_projet_programme_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/programme',
        summary: 'Creates a Programme resource.',
        tags: ['Programme'],
        description: "Creates a Programme resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nomProgramme', type: 'integer', example: 'PROGRAMME FONCTIONNEMENT'),
                        new OA\Property(property: 'superviseur', type: 'string', example: 1),
                        new OA\Property(property: 'budget', type: 'integer', example: 1000000),
                        new OA\Property(property: 'anneeFiscale', type: 'string', example: 2025),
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
                        new OA\Property(property: 'nomProgramme', type: 'integer', example: 'PROGRAMME FONCTIONNEMENT'),
                        new OA\Property(property: 'superviseur', type: 'string', example: 1),
                        new OA\Property(property: 'budget', type: 'integer', example: 1000000),
                        new OA\Property(property: 'anneeFiscale', type: 'string', example: 2025),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostProgramme');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['nomProgramme']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(Programme::class, ['nomProgramme' => $data['nomProgramme']]);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion du justificatif
        // if ($request->files->get('justificatif')) {
        //     // Téléchargez le fichier
        //     $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_justificatif_directory'), $request->files->get('justificatif'));
        //     if ($filePath) {
        //         $data['justificatif'] = $this->getParameter('app_uploads_projet_justificatif') . $filePath;
        //     }
        // }
        // Poster l'entité avec les données reçues
        try {
            $entity = new Programme();
            $data['superviseur'] = $this->userRepository->find($data['superviseur']);
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Programme']);
    }
}