<?php

namespace App\Controller\Acct\Journal;

use App\Entity\Acct\Journal;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Journal")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private FileService $fileService,
    ) {
    }

    #[Route('/core/journal', name: 'app_core_journal_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/journal',
        summary: 'Creates a Journal resource.',
        tags: ['Journal'],
        description: "Creates a Journal resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'codeJnal', type: 'string', example: 'JSGC'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Journal Journal SGBC'),
                        new OA\Property(property: 'type', type: 'string', example: 'Trésorerie'),
                        new OA\Property(property: 'justificatif', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'codeJnal', type: 'string', example: 'JSGC'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Journal Journal SGBC'),
                        new OA\Property(property: 'type', type: 'string', example: 'Trésorerie'),
                        new OA\Property(property: 'justificatif', type: 'string', example: '/uploads/acct/journal/creation/uniqueid.pdf', description: 'URL of the files'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostJournal');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['codeJnal']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(Journal::class, ['codeJnal' => $data['codeJnal']]);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion de pjFacture
        if ($request->files->get('justificatif')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_justificatif_directory'), $request->files->get('justificatif'));
            if ($filePath) {
                $data['justificatif'] = $this->getParameter('app_uploads_acct_justificatif') . $filePath;
            }
        }
        // Poster l'entité avec les données reçues
        try {
            $entity = new Journal();
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Journal']);
    }
}