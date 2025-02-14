<?php

namespace App\Controller\Core\LogAction;

use App\Repository\Core\LogActionRepository;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "LogAction")]
class GetLogsController extends AbstractController
{
    public function __construct(
        private LogActionRepository $logActionRepository // Injection du repository LogAction
    ) {
    }

    #[Route('/logs', name: 'app_logs_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/logs',
        summary: 'Retrieves a collection of LogAction resources with filters.',
        tags: ['LogAction'],
        description: "Retrieves the collection of LogAction resources, filtered by various parameters.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'operation_type',
                in: 'query',
                required: false,
                description: 'Filter by the type of operation (e.g., "create", "update", "delete").',
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'category',
                in: 'query',
                required: false,
                description: 'Filter by the category of the log.',
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'author',
                in: 'query',
                required: false,
                description: 'Filter by the author (username).',
                schema: new OA\Schema(type: 'string')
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
                                    new OA\Property(property: 'author', type: 'string', example: 'john_doe'),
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
        $author = $request->query->get('author');
        $limit = (int) $request->query->get('limit', 100);
        $page = (int) $request->query->get('page', 1);

        // Appel du repository pour récupérer les logs filtrés
        $logs = $this->logActionRepository->findFilteredLogs($operationType, $category, $author, $limit, $page);

        // Récupération du nombre total de logs pour la pagination
        $totalLogs = $this->logActionRepository->countFilteredLogs($operationType, $category, $author);
        $totalPages = ceil($totalLogs / $limit);

        // Préparer la réponse avec pagination
        $response = [
            'items' => $logs,
            'total_items' => $totalLogs,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];

        return $this->json($response, 200, [], ['groups' => ['GetCollection:LogAction']]);
    }
}
