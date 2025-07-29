<?php

namespace App\Controller\Projet\Indicateur;

use App\Entity\Projet\Indicateur;
use App\Repository\Core\UserRepository;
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

#[OA\Tag(name: "Indicateur")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
        private TypePrestationRepository $typePrestationRepository,
    ) {
    }

    #[Route('/projet/indicateur/{id<([1-9][0-9]*)>}', name: 'app_projet_indicateur_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/indicateur/{id}',
        summary: 'Updates the Indicateur resource.',
        tags: ['Indicateur'],
        description: "Updates the Indicateur resource.",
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
                        new OA\Property(property: 'TypePrestation', type: 'string', example: "SPI"),
                        new OA\Property(property: 'tauxCoutPenalite', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartCout', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartDelaiActivites', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartDelaiProjet', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRealisationTache', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRentabilite', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRetardPaiement', type: 'float', example: 55),
                        new OA\Property(property: 'tauxSatisfactionClient', type: 'float', example: 55),
                        new OA\Property(property: 'tauxSatisfactionPartenaire', type: 'float', example: 55),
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
                        new OA\Property(property: 'TypePrestation', type: 'string', example: "SPI"),
                        new OA\Property(property: 'tauxCoutPenalite', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartCout', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartDelaiActivites', type: 'float', example: 55),
                        new OA\Property(property: 'tauxEcartDelaiProjet', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRealisationTache', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRentabilite', type: 'float', example: 55),
                        new OA\Property(property: 'tauxRetardPaiement', type: 'float', example: 55),
                        new OA\Property(property: 'tauxSatisfactionClient', type: 'float', example: 55),
                        new OA\Property(property: 'tauxSatisfactionPartenaire', type: 'float', example: 55),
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
    public function data(Request $request, Indicateur $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchIndicateur');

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

        // Si le champ 'TypePrestation' est présent, effectuer la vérification d'unicité
        if (isset($data['TypePrestation'])) {
            // Vérifier si l'entité existe déjà avec un autre 'TypePrestation', en excluant l'entité actuelle par son ID
            $this->functionService->entityVerify(Indicateur::class, ['TypePrestation' => $data['TypePrestation']], $entity->getId());
        }

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Gestion du justificatif
        // if ($request->files->get('justificatif')) {
        //     // Supprimez l'ancien fichier s'il existe
        //     if ($entity->getJustificatif()) {
        //         $this->fileService->removeFile($this->getParameter('kernel.project_dir') . '/public' . $entity->getJustificatif());
        //     }
        //     // Téléchargez le fichier
        //     $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_projet_justificatif_directory'), $request->files->get('justificatif'));
        //     if ($filePath) {
        //         $data['justificatif'] = $this->getParameter('app_uploads_projet_justificatif') . $filePath;
        //     }
        // }
        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:Indicateur']);
    }
}