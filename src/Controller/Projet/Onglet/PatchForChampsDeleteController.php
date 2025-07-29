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
class PatchForChampsDeleteController extends AbstractController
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

    #[Route('/projet/onglet/for_delete_champs/{ongletId<([1-9][0-9]*)>}/delete/{champId}', name: 'app_projet_onglet_for_delete_champs_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/onglet/for_delete_champs/{ongletId}/delete/{champId}',
        summary: 'Updates the Onglet resource.',
        tags: ['Onglet'],
        description: "Updates the Onglet resource.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'ongletId',
                in: 'path',
                required: true,
                description: 'ID de l\'Onglet',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
            new OA\Parameter(
                name: 'champId',
                in: 'path',
                required: true,
                description: 'ID du champ à supprimer',
                schema: new OA\Schema(type: 'string', example: '1')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Delete logical successfully.'),
            new OA\Response(response: 400, description: 'Mauvaise requête.'),
            new OA\Response(response: 401, description: 'Unauthorized access.'),
            new OA\Response(response: 404, description: 'Not Found.')
        ]
    )]
    public function deleteChamp(int $ongletId, string $champId): Response
    {
        // Vérification d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'DeleteChampFormulaire');

        // Recherche de l'onglet
        $onglet = $this->ongletRepository->find($ongletId);

        if (!$onglet) {
            return $this->json(['code' => 404, 'message' => 'Not Found.'], 404);
        }

        // Récupération du champFormulaire de l'onglet
        $champFormulaire = $onglet->getChampFormulaire();
        if (!is_array($champFormulaire)) {
            $champFormulaire = [];
        }

        // Recherche du champ à supprimer
        $found = false;
        foreach ($champFormulaire as $key => $champ) {
            if (isset($champ['id']) && $champ['id'] == $champId) {
                // Suppression du champ
                unset($champFormulaire[$key]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            return $this->json(['code' => 404, 'message' => 'Not Found.'], 404);
        }

        // Mise à jour de l'entité
        $onglet->setChampFormulaire(array_values($champFormulaire));  // Réindexe le tableau
        try {
            $this->crudService->patchEntity($onglet, []);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json([
            'code' => 200,
            'message' => 'Delete logical successfully.'
        ], 200);
    }
}
