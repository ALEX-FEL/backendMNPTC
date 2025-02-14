<?php

namespace App\Controller\Acct\Journal;

use App\Entity\Acct\Journal;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Journal")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/acct/journal/{id<([1-9][0-9]*)>}', name: 'app_acct_journal_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/journal/{id}',
        summary: 'Updates the Journal resource.',
        tags: ['Journal'],
        description: "Updates the Journal resource.",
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
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'codeJnal', type: 'string', example: 'JSGC'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Journal Compte SGBC'),
                        new OA\Property(property: 'type', type: 'string', example: 'Trésorerie'),
                        new OA\Property(property: 'justificatif', type: 'string', example: '/uploads/acct/journal/creation/uniqueid.pdf', description: 'URL of the files'),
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
    public function data(Request $request, Journal $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchJournal');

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

        // Si le champ 'name' est présent, effectuer la vérification d'unicité
        if (isset($data['codeJnal'])) {
            // Vérifier si l'entité existe déjà avec un autre 'name', en excluant l'entité actuelle par son ID
            $this->functionService->entityVerify(Journal::class, ['codeJnal' => $data['codeJnal']], $entity->getId());
        }

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion de l'avatar
        if ($request->files->get('justificatif')) {
            // Supprimez l'ancien fichier s'il existe
            if ($entity->getJustificatif()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getJustificatif());
            }
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_justificatif_directory'), $request->files->get('justificatif'));
            if ($filePath) {
                $data['justificatif'] = $this->getParameter('app_uploads_acct_justificatif') . $filePath;
            }
        }
        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Journal']);
    }
}