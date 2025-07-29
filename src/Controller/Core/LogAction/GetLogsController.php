<?php

namespace App\Controller\Core\LogAction;

use App\Service\Core\LogService;
use App\Repository\Core\LogActionRepository;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "LogAction")]
class GetLogsController extends AbstractController
{
    private LogService $logService; // Injection du service LogService

    public function __construct(LogService $logService)
    {
        $this->logService = $logService; // Stocker le service dans la propriété
    }

    #[Route('/logger', name: 'app_logger_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/logger',
        summary: 'Retrieves a collection of LogAction resources with filters.',
        tags: ['LogAction'],
        description: "Retrieves the collection of LogAction resources, filtered by various parameters.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'operation_type',
                in: 'query',
                required: false,
                description: 'Filter by the type of operation (e.g., "create", "update", "delete", etc.).',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'create',            // Création
                        'update',            // Mise à jour
                        'delete_physical',   // Suppression physique
                        'delete_logical',    // Suppression logique
                        'restore_logical',   // Restauration logique
                    ]
                )
            ),
            new OA\Parameter(
                name: 'category',
                in: 'query',
                required: false,
                description: 'Filter by the category of the log.',
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'Comptabilité',         // Catégories liées à la comptabilité
                        'Gestion de projet',    // Gestion de projet
                        'Gestion du système',   // Gestion du système
                        'Non défini',           // Cas où la catégorie n'est pas définie
                    ]
                )
            ),
            new OA\Parameter(
                name: 'author',
                in: 'query',
                required: false,
                description: 'Filter by the author (id).',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'Limit the number of logs returned.',
                schema: new OA\Schema(type: 'integer', default: 100)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number for pagination.',
                schema: new OA\Schema(type: 'integer', default: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'items',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'operation_type', type: 'string', example: 'create'),
                                    new OA\Property(property: 'category', type: 'string', example: 'Category1'),
                                    new OA\Property(property: 'author', type: 'integer', example: 'john_doe'),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 100),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 10)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération des paramètres de la requête
        $operationType = $request->query->get('operation_type');
        $category = $request->query->get('category');
        $author = (int) $request->query->get('author');
        $limit = (int) $request->query->get('limit', 100);
        $page = (int) $request->query->get('page', 1);

        // Récupérer les logs en fonction des critères
        $logs = $this->logService->getRecentLogs($limit);

        // Filtrage des logs selon les critères
        if ($operationType) {
            $logs = array_filter($logs, function ($log) use ($operationType) {
                return isset($log->getRequestData()['actionType']) &&
                    $log->getRequestData()['actionType'] === $operationType;
            });
        }

        if ($category) {
            $logs = array_filter($logs, function ($log) use ($category) {
                $entitiesData = $log->getEntitiesData();

                // Vérifie si chaque entrée dans entitiesData contient 'category'
                foreach ($entitiesData as $data) {
                    if (isset($data['category']) && $data['category'] === $category) {
                        return true;
                    }
                }

                return false; // Si aucune entrée n'a de catégorie correspondante
            });
        }

        // if ($category) {
        //     $logs = array_filter($logs, function ($log) use ($category) {
        //         return isset($log->getEntitiesData()['category']) &&
        //             $log->getEntitiesData()['category'] === $category;
        //     });
        // }

        if ($author) {
            $logs = array_filter($logs, function ($log) use ($author) {
                $user = $log->getUser();
                return $user && $user->getId() === $author; // Utiliser getUsername ou un autre attribut de l'utilisateur
            });
        }


        // Pagination
        $totalLogs = count($logs);
        $totalPages = ($limit > 0) ? ceil($totalLogs / $limit) : 1;
        $offset = ($page - 1) * $limit;
        $logs = array_slice($logs, $offset, $limit);

        // Préparer la réponse
        $responseItems = [];
        foreach ($logs as $log) {
            // Récupérer les données des entités associées
            $entityData = $log->getEntitiesData();

            // Ajouter les détails des entités
            foreach ($entityData as &$data) {
                $entityName = $data['entity'];
                $entityId = $data['id'];

                // Utilisation du service pour récupérer l'entité par son nom et son ID 
                $entity = $this->logService->getEntityByNameAndId($entityName, $entityId);
                $data['entity_details'] = $entity;
            }

            // Préparer les informations à retourner
            $responseItems[] = [
                'id' => $log->getId(),
                'operation_type' => $log->getRequestData()['actionType'] ?? 'N/A',
                'category' => $data['category'] ?? 'N/A',
                'author' => $log->getUser() ? $log->getUser()->getLastName() : 'N/A', // Récupérer l'auteur
                'createdAt' => $log->getCreatedAt(),
                'entities_data' => $entityData,
            ];
        }

        // Retourner la réponse
        $response = [
            'items' => $responseItems,
            'total_items' => $totalLogs,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];

        return $this->json($response, 200, [], ['groups' => ['GetCollection:LogAction']]);
    }



}
