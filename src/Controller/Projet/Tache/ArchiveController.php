<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Projet\TacheRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class ArchiveController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker,
        private TacheRepository $TacheRepository,
    ) {
    }

    // Fonction partagée pour archiver et restaurer
    private function changeTacheStatus(Request $request, Tache $entity, string $action): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchTache');

        // 404 Not Found: Si la ressource n'existe pas
        if (!$entity) {
            return $this->json(['code' => 404, 'message' => 'Tache not found.'], 404);
        }

        // Essayer d'archiver ou restaurer la tâche selon l'action
        try {
            if ($action === 'archive') {
                $this->TacheRepository->Archive($entity); // Appel de la méthode Archive du Repository
                $message = 'Tache archived successfully.';
            } elseif ($action === 'restore') {
                $this->TacheRepository->Restore($entity); // Appel de la méthode Restore du Repository
                $message = 'Tache restored successfully.';
            } else {
                throw new \Exception('Invalid action.');
            }
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => $message], 200);
    }

    #[Route('/projet/tache/archive/{id<([1-9][0-9]*)>}', name: 'app_projet_tache_archive', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/tache/archive/{id}',
        summary: 'Archives the Tache resource.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The entity ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Tache archived successfully.'),
            new OA\Response(response: 404, description: 'Tache not found.'),
            new OA\Response(response: 500, description: 'Internal Server Error.')
        ]
    )]
    public function archive(Request $request, Tache $entity): Response
    {
        return $this->changeTacheStatus($request, $entity, 'archive');
    }

    #[Route('/projet/tache/restore/{id<([1-9][0-9]*)>}', name: 'app_projet_tache_restore', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/tache/restore/{id}',
        summary: 'Restores the Tache resource.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The entity ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Tache restored successfully.'),
            new OA\Response(response: 404, description: 'Tache not found.'),
            new OA\Response(response: 500, description: 'Internal Server Error.')
        ]
    )]
    public function restore(Request $request, Tache $entity): Response
    {
        return $this->changeTacheStatus($request, $entity, 'restore');
    }

    #[Route('/projet/tache/archive/livrable/{livrableId<([1-9][0-9]*)>}', name: 'app_projet_tache_archive_livrable', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/tache/archive/livrable/{livrableId}',
        summary: 'Archive all tasks related to a specific livrable.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'livrableId',
                in: 'path',
                required: true,
                description: 'The livrable ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Taches archived successfully.'),
            new OA\Response(response: 404, description: 'Livrable not found.'),
            new OA\Response(response: 500, description: 'Internal Server Error.')
        ]
    )]
    public function archiveByLivrable(int $livrableId): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchTache');

        try {
            $this->TacheRepository->archiveByLivrable($livrableId);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json([
            'code' => 200,
            'message' => 'All tasks for the given livrable have been archived successfully.'
        ], 200);
    }
}
