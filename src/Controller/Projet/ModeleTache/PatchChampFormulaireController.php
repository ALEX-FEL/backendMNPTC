<?php

namespace App\Controller\Projet\ModeleTache;

use App\Entity\Projet\Onglet;
use App\Repository\Projet\OngletRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Onglet")]
class PatchChampFormulaireController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private OngletRepository $ongletRepository,
    ) {
    }

    #[Route('/projet/modele_tache/champ_formulaire/{id<\d+>}', name: 'app_projet_modele_tache_champ_formulaire', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/modele_tache/champ_formulaire/{id<\d+>}',
        summary: 'Ajoute ou modifie un champ du formulaire d\'un onglet.',
        description: 'Ajoute un nouveau champ ou modifie un champ existant dans le champFormulaire d\'un Onglet.',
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
                mediaType: 'application/x-www-form-urlencoded', // corrigé ici
                schema: new OA\Schema(
                    type: 'object',
                    required: ['id', 'name', 'type', 'label'],
                    properties: [
                        new OA\Property(property: 'id', type: 'string', example: '1'),
                        new OA\Property(property: 'name', type: 'string', example: 'calendar'),
                        new OA\Property(property: 'type', type: 'string', example: 'calendar'),
                        new OA\Property(property: 'label', type: 'string', example: 'Date de début')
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
        // Vérification d'accès (je corrige en fonction de ce qu'on peut deviner)
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostOnglet');

        // Recherche de l'onglet
        $onglet = $this->ongletRepository->find($id);

        if (!$onglet) {
            return $this->json(['code' => 404, 'message' => 'Onglet non trouvé.'], 404);
        }

        // Récupération des données envoyées
        $data = $request->request->all();

        // Validation basique des champs requis
        foreach (['id', 'name', 'type', 'label'] as $field) {
            if (empty($data[$field])) {
                return $this->json(['code' => 400, 'message' => "Champ requis manquant: $field."], 400);
            }
        }

        // Récupération ou initialisation du champFormulaire
        $champFormulaire = $onglet->getChampFormulaire();
        if (!is_array($champFormulaire)) {
            $champFormulaire = [];
        }

        $found = false;

        // Parcours des champs existants pour modifier si trouvé
        foreach ($champFormulaire as $key => $champ) {
            if (isset($champ['id']) && $champ['id'] == $data['id']) {
                $champFormulaire[$key]['name'] = $data['name'];
                $champFormulaire[$key]['type'] = $data['type'];
                $champFormulaire[$key]['label'] = $data['label'];
                $found = true;
                break;
            }
        }

        // Si non trouvé, ajout d'un nouveau champ
        if (!$found) {
            $champFormulaire[] = [
                'id' => $data['id'],
                'name' => $data['name'],
                'type' => $data['type'],
                'label' => $data['label']
            ];
        }

        // Mise à jour de l'entité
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
