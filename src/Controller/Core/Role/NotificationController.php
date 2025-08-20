<?php

namespace App\Controller\Core\Role;

use App\Entity\Core\Notification;
use App\Entity\Core\User;
use App\Repository\Core\UserRepository;
use App\Repository\Core\NotificationRepository;
use App\Service\Core\AccessCheckerService;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Notification")]
class NotificationController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker,
        private NotificationRepository $notificationRepository,
        private EntityManagerInterface $entityManager,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/notifications', name: 'app_core_role_notifications_list', methods: ['GET'])]
    #[OA\Get(
        path: '/notifications',
        summary: 'Liste les notifications d’un utilisateur spécifié.',
        tags: ['Notification'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'userId',
                in: 'query',
                required: true,
                description: 'ID de l’utilisateur pour récupérer ses notifications',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'unreadOnly',
                in: 'query',
                required: false,
                description: 'Filtrer pour afficher uniquement les notifications non lues (true/false)',
                schema: new OA\Schema(type: 'boolean', default: false)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Numéro de la page pour la pagination',
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'Nombre de notifications par page',
                schema: new OA\Schema(type: 'integer', default: 10)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notifications récupérées avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Notifications récupérées avec succès.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'type', type: 'string', example: 'NEW_SUBTASK'),
                                    new OA\Property(property: 'message', type: 'string', example: 'Nouvelle sous-tâche "Tests unitaires" ajoutée à la tâche "Exécuter les développements prévus".'),
                                    new OA\Property(
                                        property: 'tache',
                                        type: 'object',
                                        nullable: true,
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 492),
                                            new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'user',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 123),
                                            new OA\Property(property: 'lastName', type: 'string', example: 'Doe')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'projet',
                                        type: 'object',
                                        nullable: true,
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 10),
                                            new OA\Property(property: 'nom', type: 'string', example: 'Projet 2025')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'actualite',
                                        type: 'object',
                                        nullable: true,
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 5),
                                            new OA\Property(property: 'titre', type: 'string', example: 'Mise à jour projet')
                                        ]
                                    ),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-07-24T18:00:00+01:00'),
                                    new OA\Property(property: 'isRead', type: 'boolean', example: false)
                                ]
                            )
                        ),
                        new OA\Property(property: 'total', type: 'integer', example: 50),
                        new OA\Property(property: 'page', type: 'integer', example: 1),
                        new OA\Property(property: 'limit', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Erreur 400 : Paramètre userId manquant ou invalide.'),
            new OA\Response(response: 404, description: 'Erreur 404 : Utilisateur non trouvé.')
        ]
    )]
    public function listNotifications(Request $request): Response
    {
        // $user = $this->getUser();
        // $this->accessChecker->checker($user, $this->isGranted('ROLE_USER'), 'GetNotifications');

        $userId = $request->query->getInt('userId', 0);
        if (!$userId) {
            return $this->json(['code' => 400, 'message' => 'Paramètre userId requis'], 400);
        }

        // if (!$this->isGranted('ROLE_ADMIN')) {
        //     return $this->json(['code' => 403, 'message' => 'Accès interdit : seuls les admins peuvent spécifier un userId'], 403);
        // }

        $targetUser = $this->userRepository->find($userId);
        if (!$targetUser) {
            return $this->json(['code' => 404, 'message' => 'Utilisateur non trouvé'], 404);
        }

        $unreadOnly = filter_var($request->query->get('unreadOnly', false), FILTER_VALIDATE_BOOLEAN);
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);

        $notifications = $this->notificationRepository->findByUserWithPagination($targetUser, $unreadOnly, $page, $limit);
        $total = $this->notificationRepository->countByUser($targetUser, $unreadOnly);

        return $this->json([
            'code' => 200,
            'message' => 'Notifications récupérées avec succès.',
            'data' => $notifications,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ], 200, [], ['groups' => 'Get:Notification']);
    }

    #[Route('/notifications/{id<([1-9][0-9]*)>}/read', name: 'app_core_role_notification_mark_read', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/notifications/{id}/read',
        summary: 'Marque une notification comme lue.',
        tags: ['Notification'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'L’ID de la notification à marquer comme lue',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notification marquée comme lue avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Notification marquée comme lue avec succès.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'type', type: 'string', example: 'NEW_SUBTASK'),
                                new OA\Property(property: 'message', type: 'string', example: 'Nouvelle sous-tâche "Tests unitaires" ajoutée à la tâche "Exécuter les développements prévus".'),
                                new OA\Property(
                                    property: 'tache',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 492),
                                        new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'user',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 123),
                                        new OA\Property(property: 'lastName', type: 'string', example: 'Doe')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'projet',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 10),
                                        new OA\Property(property: 'nom', type: 'string', example: 'Projet 2025')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'actualite',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 5),
                                        new OA\Property(property: 'titre', type: 'string', example: 'Mise à jour projet')
                                    ]
                                ),
                                new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-07-24T18:00:00+01:00'),
                                new OA\Property(property: 'isRead', type: 'boolean', example: true)
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Erreur 404 : Notification non trouvée.')
        ]
    )]
    public function markNotificationRead(int $id): Response
    {
        // $user = $this->getUser();
        // $this->accessChecker->checker($user, $this->isGranted('ROLE_USER'), 'MarkNotificationRead');

        $notification = $this->notificationRepository->find($id);
        if (!$notification) {
            return $this->json(['code' => 404, 'message' => 'Notification non trouvée'], 404);
        }

        // if ($notification->getUser() !== $user) {
        //     return $this->json(['code' => 403, 'message' => 'Notification non accessible'], 403);
        // }

        $notification->setIsRead(true);
        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        return $this->json([
            'code' => 200,
            'message' => 'Notification marquée comme lue avec succès.',
            'data' => $notification
        ], 200, [], ['groups' => 'Get:Notification']);
    }

    #[Route('/notifications/{id<([1-9][0-9]*)>}', name: 'app_core_role_notification_update', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/notifications/{id}',
        summary: 'Marque une notification comme lue ou non lue.',
        tags: ['Notification'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'L’ID de la notification à modifier',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['lu'],
                    properties: [
                        new OA\Property(property: 'lu', type: 'boolean', example: true)
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notification mise à jour avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Notification mise à jour avec succès.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'type', type: 'string', example: 'NEW_SUBTASK'),
                                new OA\Property(property: 'message', type: 'string', example: 'Nouvelle sous-tâche "Tests unitaires" ajoutée à la tâche "Exécuter les développements prévus".'),
                                new OA\Property(
                                    property: 'tache',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 492),
                                        new OA\Property(property: 'nomTache', type: 'string', example: 'Tests unitaires')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'user',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 123),
                                        new OA\Property(property: 'lastName', type: 'string', example: 'Doe')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'projet',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 10),
                                        new OA\Property(property: 'nom', type: 'string', example: 'Projet 2025')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'actualite',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 5),
                                        new OA\Property(property: 'titre', type: 'string', example: 'Mise à jour projet')
                                    ]
                                ),
                                new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-07-24T18:00:00+01:00'),
                                new OA\Property(property: 'isRead', type: 'boolean', example: true)
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Erreur 400 : Données invalides.'),
            new OA\Response(response: 404, description: 'Erreur 404 : Notification non trouvée.')
        ]
    )]
    public function updateNotification(int $id, Request $request): Response
    {
        // $user = $this->getUser();
        // $this->accessChecker->checker($user, $this->isGranted('ROLE_USER'), 'UpdateNotification');

        $notification = $this->notificationRepository->find($id);
        if (!$notification) {
            return $this->json(['code' => 404, 'message' => 'Notification non trouvée'], 404);
        }

        // if ($notification->getUser() !== $user) {
        //     return $this->json(['code' => 403, 'message' => 'Notification non accessible'], 403);
        // }

        $data = json_decode($request->getContent(), true);
        if (!isset($data['lu']) || !is_bool($data['lu'])) {
            return $this->json(['code' => 400, 'message' => 'Le champ "lu" doit être un booléen'], 400);
        }

        $notification->setIsRead($data['lu']);
        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        return $this->json([
            'code' => 200,
            'message' => 'Notification mise à jour avec succès.',
            'data' => $notification
        ], 200, [], ['groups' => 'Get:Notification']);
    }

    #[Route('/notifications/mark-all-read', name: 'app_core_role_notifications_mark_all_read', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/notifications/mark-all-read',
        summary: 'Marque toutes les notifications de l’utilisateur comme lues.',
        tags: ['Notification'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'userId',
                in: 'query',
                required: true,
                description: 'ID de l’utilisateur dont les notifications doivent être marquées comme lues',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Toutes les notifications marquées comme lues.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'count', type: 'integer', example: 5)
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Erreur 400 : Paramètre userId manquant ou invalide.'),
            new OA\Response(response: 404, description: 'Erreur 404 : Utilisateur non trouvé.')
        ]
    )]
    public function markAllNotificationsRead(Request $request): Response
    {
        // $user = $this->getUser();
        // $this->accessChecker->checker($user, $this->isGranted('ROLE_USER'), 'MarkAllNotificationsRead');

        $userId = $request->query->getInt('userId', 0);
        if (!$userId) {
            return $this->json(['code' => 400, 'message' => 'Paramètre userId requis'], 400);
        }

        $targetUser = $this->userRepository->find($userId);
        if (!$targetUser) {
            return $this->json(['code' => 404, 'message' => 'Utilisateur non trouvé'], 404);
        }

        $count = $this->notificationRepository->markAllAsReadForUser($targetUser);

        return $this->json([
            'success' => true,
            'count' => $count
        ], 200);
    }

    #[Route('/notifications/{id<([1-9][0-9]*)>}', name: 'app_core_role_notification_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/notifications/{id}',
        summary: 'Supprime une notification.',
        tags: ['Notification'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'L’ID de la notification à supprimer',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notification supprimée avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Erreur 404 : Notification non trouvée.')
        ]
    )]
    public function deleteNotification(int $id): Response
    {
        // $user = $this->getUser();
        // $this->accessChecker->checker($user, $this->isGranted('ROLE_USER'), 'DeleteNotification');

        $notification = $this->notificationRepository->find($id);
        if (!$notification) {
            return $this->json(['code' => 404, 'message' => 'Notification non trouvée'], 404);
        }

        // if ($notification->getUser() !== $user) {
        //     return $this->json(['code' => 403, 'message' => 'Notification non accessible'], 403);
        // }

        $this->entityManager->remove($notification);
        $this->entityManager->flush();

        return $this->json(['success' => true], 200);
    }
}