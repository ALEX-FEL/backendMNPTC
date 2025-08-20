<?php

namespace App\Controller\Projet\Actualite;

use App\Entity\Projet\Actualite;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Service\Core\NotificationService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Actualite")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private TacheRepository $tacheRepository,
        private UserRepository $userRepository,
        private NotificationService $notificationService
    ) {
    }

    #[Route('/projet/actualite', name: 'app_projet_actualite_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/actualite',
        summary: 'Creates an Actualite resource.',
        tags: ['Actualite'],
        description: "Creates an Actualite resource and notifies the responsible user.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'tache', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: "typeOperation", type: "string", enum: ['Actualités', 'Difficultés Rencontrées'], example: "Actualités"),
                        new OA\Property(property: 'auteur', type: 'integer', example: 1),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Actualite created successfully.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'tache', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'test'),
                        new OA\Property(property: 'typeOperation', type: 'string', example: 'Actualités'),
                        new OA\Property(property: 'auteur', type: 'integer', example: 1),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostActualite');

        $data = array_merge($request->request->all(), $request->files->all());

        $this->functionService->validate($data);

        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            $entity = new Actualite();
            $data['auteur'] = $this->userRepository->find($data['auteur']);
            $tache = $this->tacheRepository->find($data['tache']);
            $data['tache'] = $tache;
            $data = $this->crudService->postEntity($entity, $data);

            // Notifier le responsable de la tâche
            $this->notificationService->createNewActualiteNotification($entity, $tache->getResponsable());
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        return $this->json($data, 201, [], ['groups' => 'Get:Actualite']);
    }
}