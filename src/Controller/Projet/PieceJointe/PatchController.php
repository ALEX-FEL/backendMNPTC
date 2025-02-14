<?php

namespace App\Controller\Projet\PieceJointe;

use App\Entity\Projet\PieceJointe;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\TypePrestationRepository;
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

#[OA\Tag(name: "PieceJointe")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
    ) {
    }

    #[Route('/projet/piece_jointe/{id<([1-9][0-9]*)>}', name: 'app_projet_piece_jointe_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/piece_jointe/{id}',
        summary: 'Updates the PieceJointe resource.',
        tags: ['PieceJointe'],
        description: "Updates the PieceJointe resource.",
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
                        new OA\Property(property: 'tache', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'fichier', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'tache', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'fichier', type: 'string', format: 'binary', description: 'URL of the file'),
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
    public function data(Request $request, PieceJointe $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchPieceJointe');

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

        // Gestion du justificatif si présent
        if (!empty($data['fichier']) && $request->files->get('fichier')) {
            if ($entity->getFichier()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getFichier());
            }
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_tache_directory'), $request->files->get('fichier'));
            if ($filePath) {
                $data['fichier'] = $this->getParameter('app_uploads_projet_tache') . $filePath;
            }
        }
        // Mettre à jour l'entité avec les données reçues
        try {

            $data['tache'] = $this->tacheRepository->find($data['tache']);
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:PieceJointe']);
    }
}