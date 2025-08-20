<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\TacheRepository;
use App\Service\Core\AccessCheckerService;
use App\Service\Core\CrudService;
use App\Service\Core\NotificationService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class TacheSousTacheController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker,
        private CrudService $crudService,
        private TacheRepository $tacheRepository,
        private UserRepository $userRepository,
        private NotificationService $notificationService
    ) {
    }

    #[Route('/projet/tache/sous-tache', name: 'app_projet_tache_sous_tache_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/tache/sous-tache',
        summary: 'Creates a subtask for a Tache resource.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object', 
                    required: ['nomTache', 'parentTache', 'responsable', 'dateDebut', 'dateFin', 'statut'],
                    properties: [
                        new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires'),
                        new OA\Property(property: 'parentTache', type: 'integer', example: 491),
                        new OA\Property(property: 'responsable', type: 'integer', example: 123),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-07-25T08:00:00+01:00'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date-time', example: '2025-07-30T17:00:00+01:00'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Pas Commencé')
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Subtask created successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 201),
                        new OA\Property(property: 'message', type: 'string', example: 'Subtask created successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 492),
                                new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires'),
                                new OA\Property(
                                    property: 'parentTache',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 491),
                                        new OA\Property(property: 'nomTache', type: 'string', example: 'Exécuter les développements prévus')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'responsable',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 123),
                                        new OA\Property(property: 'lastName', type: 'string', example: 'Doe')
                                    ]
                                ),
                                new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-07-25T08:00:00+01:00'),
                                new OA\Property(property: 'dateFin', type: 'string', format: 'date-time', example: '2025-07-30T17:00:00+01:00'),
                                new OA\Property(property: 'statut', type: 'string', example: 'Pas Commencé')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.'),
            new OA\Response(response: 404, description: 'Error 404: Parent task or user not found.')
        ]
    )]
    public function createSousTache(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostTache');

        $data = $request->request->all();

        if (!isset($data['nomTache'], $data['parentTache'], $data['responsable'], $data['dateDebut'], $data['dateFin'], $data['statut'])) {
            return $this->json(['code' => 400, 'message' => 'Missing required parameters'], 400);
        }

        $parentTache = $this->tacheRepository->find($data['parentTache']);
        if (!$parentTache) {
            return $this->json(['code' => 404, 'message' => 'Parent task not found'], 404);
        }

        $responsable = $this->userRepository->find($data['responsable']);
        if (!$responsable) {
            return $this->json(['code' => 404, 'message' => 'User not found'], 404);
        }

        $sousTache = new Tache();
        $sousTache->setNomTache($data['nomTache']);
        $sousTache->setParentTache($parentTache);
        $sousTache->setResponsable($responsable);
        $sousTache->setDateDebut(new \DateTime($data['dateDebut']));
        $sousTache->setDateFin(new \DateTime($data['dateFin']));
        $sousTache->setStatut($data['statut']);
        $sousTache->setProjet($parentTache->getProjet());
        $sousTache->setLivrable($parentTache->getLivrable());

        // Préparer les données pour CrudService, en excluant parentTache, responsable, projet et livrable
        $dataForCrud = [
            'nomTache' => $data['nomTache'],
            'dateDebut' => $data['dateDebut'],
            'dateFin' => $data['dateFin'],
            'statut' => $data['statut'],
        ];

        try {
            $sousTache = $this->crudService->postEntity($sousTache, $dataForCrud);
            $this->notificationService->createNewSubtaskNotification($sousTache, $responsable);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json([
            'code' => 201,
            'message' => 'Subtask created successfully.',
            'data' => $sousTache
        ], 201, [], ['groups' => 'Get:Tache']);
    }

    #[Route('/projet/tache/{id<([1-9][0-9]*)>}/sous-taches', name: 'app_projet_tache_sous_taches_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/tache/{id}/sous-taches',
        summary: 'Lists all subtasks of a Tache resource.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The ID of the parent Tache',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Subtasks retrieved successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Subtasks retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 492),
                                    new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires'),
                                    new OA\Property(
                                        property: 'parentTache',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 491),
                                            new OA\Property(property: 'nomTache', type: 'string', example: 'Exécuter les développements prévus')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'responsable',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 123),
                                            new OA\Property(property: 'lastName', type: 'string', example: 'Doe')
                                        ]
                                    ),
                                    new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-07-25T08:00:00+01:00'),
                                    new OA\Property(property: 'dateFin', type: 'string', format: 'date-time', example: '2025-07-30T17:00:00+01:00'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Pas Commencé')
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.'),
            new OA\Response(response: 404, description: 'Error 404: Parent task not found.')
        ]
    )]
    public function listSousTaches(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetTache');

        $tache = $this->tacheRepository->find($id);
        if (!$tache) {
            return $this->json(['code' => 404, 'message' => 'Parent task not found'], 404);
        }

        $sousTaches = $tache->getSousTaches();

        return $this->json([
            'code' => 200,
            'message' => 'Subtasks retrieved successfully.',
            'data' => $sousTaches
        ], 200, [], ['groups' => 'GetCollection:Tache']);
    }

    #[Route('/projet/tache/sous-tache/{id<([1-9][0-9]*)>}', name: 'app_projet_tache_sous_tache_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/projet/tache/sous-tache/{id}',
        summary: 'Updates a subtask of a Tache resource.',
        tags: ['Tache'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The ID of the subtask to update',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires modifiés'),
                        new OA\Property(property: 'responsable', type: 'integer', example: 124),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-07-26T08:00:00+01:00'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date-time', example: '2025-07-31T17:00:00+01:00'),
                        new OA\Property(property: 'statut', type: 'string', example: 'En Cours')
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Subtask updated successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Subtask updated successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 492),
                                new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires modifiés'),
                                new OA\Property(
                                    property: 'parentTache',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 491),
                                        new OA\Property(property: 'nomTache', type: 'string', example: 'Exécuter les développements prévus')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'responsable',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 124),
                                        new OA\Property(property: 'lastName', type: 'string', example: 'Smith')
                                    ]
                                ),
                                new OA\Property(property: 'dateDebut', type: 'string', format: 'date-time', example: '2025-07-26T08:00:00+01:00'),
                                new OA\Property(property: 'dateFin', type: 'string', format: 'date-time', example: '2025-07-31T17:00:00+01:00'),
                                new OA\Property(property: 'statut', type: 'string', example: 'En Cours')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.'),
            new OA\Response(response: 404, description: 'Error 404: Subtask or user not found.')
        ]
    )]
    public function updateSousTache(int $id, Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchTache');

        $sousTache = $this->tacheRepository->find($id);
        if (!$sousTache) {
            return $this->json(['code' => 404, 'message' => 'Subtask not found'], 404);
        }

        if (!$sousTache->getParentTache()) {
            return $this->json(['code' => 400, 'message' => 'This task is not a subtask'], 400);
        }

        $data = $request->request->all();

        $originalStatut = $sousTache->getStatut();
        if (isset($data['nomTache'])) {
            $sousTache->setNomTache($data['nomTache']);
        }
        if (isset($data['responsable'])) {
            $responsable = $this->userRepository->find($data['responsable']);
            if (!$responsable) {
                return $this->json(['code' => 404, 'message' => 'User not found'], 404);
            }
            $sousTache->setResponsable($responsable);
        }
        if (isset($data['dateDebut'])) {
            $sousTache->setDateDebut(new \DateTime($data['dateDebut']));
        }
        if (isset($data['dateFin'])) {
            $sousTache->setDateFin(new \DateTime($data['dateFin']));
        }
        if (isset($data['statut'])) {
            $sousTache->setStatut($data['statut']);
        }

        // Préparer les données pour CrudService, en excluant responsable, projet et livrable
        $dataForCrud = [];
        if (isset($data['nomTache'])) {
            $dataForCrud['nomTache'] = $data['nomTache'];
        }
        if (isset($data['dateDebut'])) {
            $dataForCrud['dateDebut'] = $data['dateDebut'];
        }
        if (isset($data['dateFin'])) {
            $dataForCrud['dateFin'] = $data['dateFin'];
        }
        if (isset($data['statut'])) {
            $dataForCrud['statut'] = $data['statut'];
        }

        try {
            $sousTache = $this->crudService->postEntity($sousTache, $dataForCrud);

            if (isset($data['statut']) && $originalStatut !== $data['statut'] && in_array($data['statut'], ['Fait', 'Terminé', 'Archive'])) {
                $this->notificationService->createTaskCompletedNotification($sousTache, $sousTache->getResponsable());
            }
            if (isset($data['statut']) && in_array($data['statut'], ['En Cours', 'Pas Commencé']) && $sousTache->getDateFin() < new \DateTimeImmutable()) {
                $this->notificationService->createTaskLateNotification($sousTache, $sousTache->getResponsable());
            }
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json([
            'code' => 200,
            'message' => 'Subtask updated successfully.',
            'data' => $sousTache
        ], 200, [], ['groups' => 'Get:Tache']);
    }
}