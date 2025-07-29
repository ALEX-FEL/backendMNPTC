<?php

namespace App\Controller\Projet\LivrableOnglet;

use App\Entity\Projet\LivrableOnglet;
use App\Entity\Projet\Onglet;
use App\Repository\Core\DepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\LivrableOngletRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\OngletRepository;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "LivrableOnglet")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private LivrableRepository $livrableRepository,
        private OngletRepository $ongletRepository,
        private LivrableOngletRepository $livrableOngletRepository,
    ) {
    }

    #[Route('/projet/livrable_onglet', name: 'app_projet_livrable_onglet_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/livrable_onglet',
        summary: 'Creates a LivrableOnglet resource.',
        tags: ['LivrableOnglet'],
        description: "Creates a LivrableOnglet resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'idLivrable', type: 'integer', example: 1),
                        new OA\Property(property: 'idOnglet', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'valeurFormulaire',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(
                                type: 'string'
                            ),
                            example: [
                                ['champ' => 'datedebut', 'valeur' => '20/02/2024'],
                                ['champ' => 'montanttth', 'valeur' => '100'],
                            ] 
                        ),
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
                        new OA\Property(property: 'idLivrable', type: 'integer', example: 1),
                        new OA\Property(property: 'idOnglet', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'valeurFormulaire',
                            type: 'object',
                            additionalProperties: new OA\AdditionalProperties(
                                type: 'string'
                            ),
                            example: [
                                ['champ' => 'datedebut', 'valeur' => '20/02/2024'],
                                ['champ' => 'montanttth', 'valeur' => '100'],
                            ] 
                        ),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
   
public function data(Request $request, EntityManagerInterface $em): Response
{
    $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostLivrableOnglet');

    // On merge les champs texte + fichiers
    $data = array_merge($request->request->all(), $request->files->all());

    $this->functionService->validate($data);
    $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

    try {
        $idLivrable = $data['idLivrable'];
        $idOnglet = $data['idOnglet'];

        $existing = $this->livrableOngletRepository->findByLivrableAndOnglet($idLivrable, $idOnglet);

        $data['idLivrable'] = $this->livrableRepository->find($idLivrable);
        $data['idOnglet'] = $this->ongletRepository->find($idOnglet);

        // Traitement du champ valeurFormulaire
        $valeurFormulaire = $data['valeurFormulaire'] ?? null;

        // Si valeurFormulaire est une chaîne JSON, on la décode
        if (is_string($valeurFormulaire)) {
            $decoded = json_decode($valeurFormulaire, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $valeurFormulaire = $decoded;
            } else {
                return $this->json([
                    'code' => 400,
                    'message' => 'Le champ valeurFormulaire doit être un JSON valide ou un tableau associatif.'
                ], 400);
            }
        }

        if (!is_array($valeurFormulaire)) {
            return $this->json([
                'code' => 400,
                'message' => "valeurFormulaire doit être un tableau d'objets { champ, valeur }"
            ], 400);
        }

        // Obtenir les types de champ depuis l'onglet configuré
        $onglet = $em->getRepository(Onglet::class)->find($idOnglet);
        $typesByChamp = [];
        if ($onglet instanceof Onglet && is_array($onglet->getChampFormulaire())) {
            foreach ($onglet->getChampFormulaire() as $champ) {
                if (isset($champ['name'], $champ['type'])) {
                    $typesByChamp[$champ['name']] = $champ['type'];
                }
            }
        }

        foreach ($valeurFormulaire as $index => &$item) {
            if (!is_array($item) || !isset($item['champ'], $item['valeur']) || !is_string($item['champ'])) {
                return $this->json([
                    'code' => 400,
                    'message' => "L'élément à l'index $index doit contenir 'champ' (string) et 'valeur'."
                ], 400);
            }

            $champName = $item['champ'];
            $champType = $typesByChamp[$champName] ?? null;

            if ($champType === 'file') {
    $uploadedFiles = $request->files->all();

    if (isset($uploadedFiles[$champName]) && $uploadedFiles[$champName] instanceof UploadedFile) {
        $uploadedFile = $uploadedFiles[$champName];

        $filePath = $this->fileService->uploadFile(
            $this->getParameter('app_uploads_projet_core_directory'),
            $uploadedFile
        );

        if ($filePath) {
            $item['valeur'] = $this->getParameter('app_uploads_projet_core') . $filePath;
        } else {
            return $this->json([
                'code' => 500,
                'message' => "Erreur lors de l'upload du fichier pour le champ '{$champName}'."
            ], 500);
        }
    } else {
        // Aucun fichier envoyé → on met une chaîne vide
        $item['valeur'] = "";
    }
} else {
    if (!is_string($item['valeur']) && !is_numeric($item['valeur'])) {
        return $this->json([
            'code' => 400,
            'message' => "La valeur du champ '{$champName}' doit être une chaîne ou un nombre."
        ], 400);
    }
}

        }

        $data['valeurFormulaire'] = $valeurFormulaire;

        // Création ou mise à jour
        if ($existing) {
            $data = $this->crudService->patchEntity($existing, $data);
            return $this->json($data, 200, [], ['groups' => 'Get:LivrableOnglet']);
        }

        $entity = new LivrableOnglet();
        $data = $this->crudService->postEntity($entity, $data);
    } catch (\Exception $e) {
        return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
    }

    return $this->json($data, 201, [], ['groups' => 'Get:LivrableOnglet']);
}


}