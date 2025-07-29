<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\DocumentTypeRepository;
use App\Repository\Projet\LivrableRepository;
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

#[OA\Tag(name: "Tache")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private TacheRepository $TacheRepository, // Injection du repository directement
        private ProjetRepository $projetRepository,
        private LivrableRepository $livrableRepository,
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
        private DocumentTypeRepository $documentTypeRepository,
    ) {
    }

    #[Route('/projet/tache/{id<([1-9][0-9]*)>}', name: 'app_projet_tache_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/tache/{id}',
        summary: 'Updates the Tache resource.',
        tags: ['Tache'],
        description: "Updates the Tache resource.",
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
                        new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 55),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dependance', type: 'integer', example: 1),
                        new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrreedd'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
                        new OA\Property(property: 'documentType', type: 'integer', example: 1),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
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
                        new OA\Property(property: 'nomTache', type: 'string', example: 'ffttrre edd'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 55),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dependance', type: 'integer', example: 1),
                        new OA\Property(property: 'justificatifAchevement', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'niveauPriorite', type: 'string', example: 'Faible'),
                        new OA\Property(property: 'Commentaire', type: 'string', example: 'ffttrreedd'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Pas commencé'),
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
                        new OA\Property(property: 'documentType', type: 'integer', example: 1),
                        new OA\Property(property: 'numeroOrdre', type: 'integer', example: 1),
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
    public function data(Request $request, Tache $entity): Response
    {
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchTache');

        // 404 Not Found: Si la ressource n'existe pas
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données de la requête (JSON ou formulaire)
        $data = array_merge($request->request->all(), $request->files->all());

        // Vérifier et valider les données fournies
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion du justificatif si présent
        if (!empty($data['justificatifAchevement']) && $request->files->get('justificatifAchevement')) {
            if ($entity->getJustificatifAchevement()) {
                $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getJustificatifAchevement());
            }
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_tache_directory'), $request->files->get('justificatifAchevement'));
            if ($filePath) {
                $data['justificatifAchevement'] = $this->getParameter('app_uploads_projet_tache') . $filePath;
            }
        }

        // Gérer les relations uniquement si les champs sont fournis
        try {
            if (!empty($data['livrable'])) {
                $projet = $this->livrableRepository->findProjet($data['livrable']);
                $data['projet'] = $projet ? $this->projetRepository->find($projet) : null;
                $data['livrable'] = $this->livrableRepository->find($data['livrable']);
            }

            if (!empty($data['dependance'])) {
                $data['dependance'] = $this->tacheRepository->find($data['dependance']);
            }
            if (strtolower($data['statut'] ?? '') === 'archive') {
                $data['isArchive'] = 1;
            }else{
                $data['isArchive'] = 0;
            }

            if (!empty($data['responsable'])) {
                $data['responsable'] = $this->userRepository->find($data['responsable']);
            }
            if (!empty($data['documentType'])) {
                $data['documentType'] = $this->documentTypeRepository->find($data['documentType']);
            }

            // Appliquer les modifications seulement sur les champs fournis
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Tache']);
    }


}