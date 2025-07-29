<?php

namespace App\Controller\Com\Courrier;

use App\Entity\Com\Courrier;
use App\Repository\Core\DepartementRepository;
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

#[OA\Tag(name: "Courrier")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
        private DepartementRepository $departementRepository,
    ) {
    }

    #[Route('/com/courrier', name: 'app_com_courrier_post', methods: ['POST'])]
    #[OA\Post(
        path: '/com/courrier',
        summary: 'Creates a courrier resource.',
        tags: ['Courrier'],
        description: "Creates a courrier resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'dateCourriers', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'reference', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'numOrdre', type: 'integer', example: 1),
                        new OA\Property(property: 'objet', type: 'string', example: 'objet XXXX'),
                        new OA\Property(property: "type", type: "string", enum: ['Entrant', 'Sortant'], example: "Entrant"),
                        new OA\Property(property: 'origine', type: 'string', example: 'origine'),
                        new OA\Property(property: 'destinataire', type: 'string', example: 'destinataire'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire XXXX'),
                        new OA\Property(property: "delaiTraitement", type: "string", enum: ['01 Jour', '02 Jours', '03 Jours', '07 Jours'], example: "01 Jour"),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'responsableTraitement', type: 'integer', example: 1),
                        new OA\Property(property: 'unite', type: 'integer', example: 1),
                        new OA\Property(property: 'dateTraitement', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'refCourrierTraite', type: 'string', example: 'refCourrierTraite XXXX'),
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
                        new OA\Property(property: 'dateCourriers', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'reference', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'numOrdre', type: 'integer', example: 1),
                        new OA\Property(property: 'objet', type: 'string', example: 'objet XXXX'),
                        new OA\Property(property: "type", type: "string", enum: ['Entrant', 'Sortant'], example: "Entrant"),
                        new OA\Property(property: 'origine', type: 'string', example: 'origine'),
                        new OA\Property(property: 'destinataire', type: 'string', example: 'destinataire'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire XXXX'),
                        new OA\Property(property: "delaiTraitement", type: "string", enum: ['01 Jour', '02 Jours', '03 Jours', '07 Jours'], example: "01 Jour"),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'responsableTraitement', type: 'integer', example: 1),
                        new OA\Property(property: 'unite', type: 'integer', example: 1),
                        new OA\Property(property: 'dateTraitement', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'refCourrierTraite', type: 'string', example: 'refCourrierTraite XXXX'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostCourrier');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);


        // Poster l'entité avec les données reçues
        try {
            $entity = new Courrier();
            
            if (!empty($data['responsableTraitement'])) {
                $data['responsableTraitement'] = $this->userRepository->find($data['responsableTraitement']);
            }

            if (!empty($data['unite'])) {
                $data['unite'] = $this->departementRepository->find($data['unite']);
            }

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
        return $this->json($data, 201, [], ['groups' => 'Get:Courrier']);
    }
}