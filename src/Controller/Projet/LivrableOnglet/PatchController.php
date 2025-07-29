<?php

namespace App\Controller\Projet\LivrableOnglet;

use App\Entity\Projet\LivrableOnglet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\LivrableRepository;
use App\Repository\Projet\OngletRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Repository\Core\DepartementRepository;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "LivrableOnglet")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private LivrableRepository $livrableRepository,
        private OngletRepository $ongletRepository,
    ) {
    }

    #[Route('/projet/livrable_onglet/{id<([1-9][0-9]*)>}', name: 'app_projet_livrable_onglet_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/livrable_onglet/{id}',
        summary: 'Updates the LivrableOnglet resource.',
        tags: ['LivrableOnglet'],
        description: "Updates the LivrableOnglet resource.",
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
                response: 200,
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
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request, LivrableOnglet $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchLivrableOnglet');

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

        // Mettre à jour l'entité avec les données reçues
        try {
            
            if (isset($data['idLivrable'])) {
                $data['idLivrable'] = $this->livrableRepository->find($data['idLivrable']);
            }
            if (isset($data['idOnglet'])) {
                $data['idOnglet'] = $this->ongletRepository->find($data['idOnglet']);
            }
            
            if (isset($data['valeurFormulaire'])) {
                $valeurFormulaire = $data['valeurFormulaire'];

                // Si c'est déjà un tableau (par exemple envoyé par JS)
                if (is_array($valeurFormulaire)) {
                    // Check de structure
                    foreach ($valeurFormulaire as $index => $item) {
                        if (
                            !is_array($item) ||
                            !isset($item['champ'], $item['valeur']) ||
                            !is_string($item['champ']) ||
                            (!is_string($item['valeur']) && !is_numeric($item['valeur'])) // permet des valeurs numériques aussi
                        ) {
                            return $this->json([
                                'code' => 400,
                                'message' => "L'élément de valeurFormulaire à l'index $index doit contenir les clés 'champ' (string) et 'valeur' (string ou nombre)."
                            ], 400);
                        }
                    }
                }
                // Si c’est une chaîne vide
                elseif (is_string($valeurFormulaire) && trim($valeurFormulaire) === '') {
                    $data['valeurFormulaire'] = null;
                }
                // Si c'est un JSON encodé
                elseif (is_string($valeurFormulaire)) {
                    $decoded = json_decode($valeurFormulaire, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        // Vérif de structure même sur JSON décodé
                        foreach ($decoded as $index => $item) {
                            if (
                                !is_array($item) ||
                                !isset($item['champ'], $item['valeur']) ||
                                !is_string($item['champ']) ||
                                (!is_string($item['valeur']) && !is_numeric($item['valeur']))
                            ) {
                                return $this->json([
                                    'code' => 400,
                                    'message' => "L'élément de valeurFormulaire à l'index $index (décodé du JSON) doit contenir 'champ' (string) et 'valeur' (string ou nombre)."
                                ], 400);
                            }
                        }
                        $data['valeurFormulaire'] = $decoded;
                    } else {
                        return $this->json([
                            'code' => 400,
                            'message' => 'Le champ valeurFormulaire doit être un JSON valide ou un tableau associatif.'
                        ], 400);
                    }
                }
            } else {
                $data['valeurFormulaire'] = null;
            }



            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => 'Get:LivrableOnglet']);
    }
}