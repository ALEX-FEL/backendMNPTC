<?php

namespace App\Controller\Com\BoiteIdee;

use App\Entity\Com\BoiteIdee;
use App\Repository\Core\UserRepository;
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

#[OA\Tag(name: "BoiteIdee")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/comAll/boite_idee', name: 'app_com_boite_idee_post', methods: ['POST'])]
    #[OA\Post(
        path: '/comAll/boite_idee',
        summary: 'Creates a boite_idee resource.',
        tags: ['BoiteIdee'],
        description: "Creates a boite_idee resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'titre', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'description', type: 'string', example: 'description XXXX'),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'titre', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'description', type: 'string', example: 'description XXXX'),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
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
        // $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostBoiteIdee');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new BoiteIdee();
            // if (!empty($data['soumissionnaire'])) {
            //     $data['soumissionnaire'] = $this->userRepository->find($data['soumissionnaire']);
            // }

            // if (!empty($data['marcheValide'])) {
            //     $data['marcheValide'] = $this->projetDcaoRepository->find($data['marcheValide']);
            // }

            if ($request->files->get('pj')) {
                
                // Téléchargez le fichier
                $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_com_core_directory'), $request->files->get('pj'));
                if ($filePath) {
                    $data['pj'] = $this->getParameter('app_uploads_com_core') . $filePath;
                }
            }

            foreach ($data as $key => $value) {
                if ($value === '') {
                    $data[$key] = null;
                }
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:BoiteIdee']);
    }
}