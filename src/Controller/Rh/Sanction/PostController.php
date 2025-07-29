<?php

namespace App\Controller\Rh\Sanction;

use App\Entity\Rh\Sanction;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Sanction")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private FileService $fileService,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/rh/sanction/sanction', name: 'app_sanction_post', methods: ['POST'])]
    #[OA\Post(
        path: '/rh/sanction/sanction',
        summary: 'Creates a Sanction resource.',
        tags: ['Sanction'],
        description: "Creates a Sanction resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'destinataire', type: 'integer', example: 1),
                        new OA\Property(property: 'origine', type: 'integer', example: 1),
                        new OA\Property(property: 'dateSanction', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'PJ', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'type', type: 'string', example: 'Lettre'),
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
                        new OA\Property(property: 'destinataire', type: 'integer', example: 1),
                        new OA\Property(property: 'origine', type: 'integer', example: 1),
                        new OA\Property(property: 'dateSanction', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'motif', type: 'string', example: 'motif 1'),
                        new OA\Property(property: 'PJ', type: 'string', example: "/uploads/rh/sanction/uniqueid.pdf"),
                        new OA\Property(property: 'type', type: 'string', enum: ['Avertissement', 'Blame', "Demande d'explication", 'mise à pied', 'Lettre'], example: 'Avertissement'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostSanction');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new Sanction();

            
        // Gestion du ficheValidation
        if ($request->files->get('PJ')) {
           
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_rh_sanction_directory'), $request->files->get('PJ'));
            if ($filePath) {
                $data['PJ'] = $this->getParameter('app_uploads_rh_sanction') . $filePath;
            }
        }
            
            if (isset($data['destinataire'])) {
                $data['destinataire'] = $this->userRepository->find($data['destinataire']);
            }
            if (isset($data['origine'])) {
                $data['origine'] = $this->userRepository->find($data['origine']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Sanction']);
    }
}