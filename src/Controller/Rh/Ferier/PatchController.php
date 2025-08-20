<?php

namespace App\Controller\Rh\Ferier;

use App\Entity\Rh\Ferier;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "Ferier")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/rh/ferier/{id<([1-9][0-9]*)>}', name: 'app_rh_ferier_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/rh/ferier/{id}',
        summary: 'Updates the Ferier resource.',
        tags: ['Ferier'],
        description: "Updates the Ferier resource.",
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'nomFerier', type: 'string', example: "Nouvelle année"),
                        new OA\Property(property: 'date', type: 'string', format: 'date', example: "2025-01-01")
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
                        new OA\Property(property: 'nomFerier', type: 'string', example: "Nouvelle année"),
                        new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-01-01T00:00:00+00:00'),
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
    public function data(Request $request, Ferier $entity): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchFerier');

        if (!$entity) {
            throw new EntityNotFoundException();
        }

        $data = array_merge($request->request->all(), $request->files->all());

        if (isset($data['date'])) {
            try {
                $data['date'] = new \DateTimeImmutable($data['date']);
            } catch (\Exception $e) {
                return $this->json(['code' => 400, 'message' => 'Format de date invalide (attendu : Y-m-d)'], 400);
            }
        }

        $this->functionService->entityValide($data, []);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json($data, 200, [], ['groups' => 'Get:Ferier']);
    }
}