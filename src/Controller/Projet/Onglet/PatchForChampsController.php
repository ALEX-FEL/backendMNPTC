<?php

namespace App\Controller\Projet\Onglet;

use App\Entity\Projet\Onglet;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\OngletRepository;
use App\Repository\Projet\ModeleTacheRepository;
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

#[OA\Tag(name: "Onglet")]
class PatchForChampsController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private DepartementRepository $departementRepository,
        private UserRepository $userRepository,
        private ModeleTacheRepository $modeleRepository,
        private OngletRepository $ongletRepository,
    ) {
    }

    #[Route('/projet/onglet/for_champs/{id<([1-9][0-9]*)>}', name: 'app_projet_onglet_for_champs_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/onglet/for_champs/{id}',
        summary: 'Updates the Onglet resource.',
        tags: ['Onglet'],
        description: "Updates the Onglet resource.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de l\'Onglet',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['id', 'name', 'type', 'label'],
                    properties: [
                        new OA\Property(property: 'id', type: 'string', example: '1'),
                        new OA\Property(property: 'name', type: 'string', example: 'nomChamps'),
                        new OA\Property(property: 'type', type: 'string', example: 'select'),
                        new OA\Property(property: 'label', type: 'string', example: 'Nom Champs'),
                        new OA\Property(
                            property: 'option',
                            type: 'array',
                            items: new OA\Items(type: 'string'),
                            example: ['A', 'B', 'C']
                        ),
                        new OA\Property(
                            property: 'isMultiple',
                            type: 'boolean',
                            example: true,
                            description: '1 pour sélection multiple, 0 pour simple'
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Champ ajouté ou modifié.'),
            new OA\Response(response: 400, description: 'Mauvaise requête.'),
            new OA\Response(response: 401, description: 'Non autorisé.'),
            new OA\Response(response: 404, description: 'Onglet non trouvé.')
        ]
    )]
    public function patchChampFormulaire(Request $request, int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostOnglet');

        $onglet = $this->ongletRepository->find($id);

        if (!$onglet) {
            return $this->json(['code' => 404, 'message' => 'Onglet non trouvé.'], 404);
        }

        $data = $request->request->all();
        $options = $request->get('option', []);
        if (is_string($options)) {
            $options = array_map('trim', explode(',', $options));
        } elseif (!is_array($options)) {
            $options = [];
        }

        $isMultiple = isset($data['isMultiple']) ? filter_var($data['isMultiple'], FILTER_VALIDATE_BOOLEAN) : false;

        foreach (['id', 'name', 'type', 'label'] as $field) {
            if (empty($data[$field])) {
                return $this->json(['code' => 400, 'message' => "Champ requis manquant: $field."], 400);
            }
        }

        $champFormulaire = $onglet->getChampFormulaire();
        if (!is_array($champFormulaire)) {
            $champFormulaire = [];
        }

        $found = false;

        foreach ($champFormulaire as $key => $champ) {
            if (isset($champ['id']) && $champ['id'] == $data['id']) {
                $champFormulaire[$key] = array_merge($champ, [
                    'name' => $data['name'],
                    'type' => $data['type'],
                    'label' => $data['label'],
                    'option' => $options,
                    'isMultiple' => $isMultiple,
                ]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            $champFormulaire[] = [
                'id' => $data['id'],
                'name' => $data['name'],
                'type' => $data['type'],
                'label' => $data['label'],
                'option' => $options,
                'isMultiple' => $isMultiple,
            ];
        }

        $onglet->setChampFormulaire($champFormulaire);

        try {
            $this->crudService->patchEntity($onglet, []);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json([
            'message' => $found ? 'Champ modifié.' : 'Nouveau champ ajouté.',
            'champFormulaire' => $champFormulaire
        ], 200);
    }
}
