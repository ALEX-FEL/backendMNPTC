<?php

namespace App\Controller\Core\Service;

use App\Entity\Core\Service;
use App\Repository\Core\UserRepository;
use App\Repository\Core\ServiceRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Service")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
        private ServiceRepository $serviceRepository,
    ) {}

    #[Route('/core/service/{id<([1-9][0-9]*)>}', name: 'app_core_service_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/service/{id}',
        summary: 'Modifier un service existant',
        description: 'Met à jour les informations d’un service existant (nom, sigle, chef, etc.)',
        tags: ['Service'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Identifiant du service à modifier',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'nom', type: 'string', example: 'Direction des Finances'),
                    new OA\Property(property: 'sigle', type: 'string', example: 'DF'),
                    new OA\Property(property: 'emailService', type: 'string', example: 'finances@dg.gov'),
                    new OA\Property(property: 'telephone', type: 'string', example: '0022860123456'),
                    new OA\Property(property: 'isActive', type: 'boolean', example: true),
                    new OA\Property(
                        property: 'isDirection', 
                        type: 'boolean', 
                        example: true,
                        description: 'Indique si le service est une direction (true) ou un simple service (false)'
                    ),
                    new OA\Property(
                        property: 'isVisibleInTransmission', 
                        type: 'boolean', 
                        example: false,
                        description: 'Indique si le service est visible lors de la première transmission de courrier'
                    ),
                    new OA\Property(property: 'idChefService', type: 'integer', example: 5),
                    new OA\Property(property: 'idServiceParent', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Service mis à jour avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Mise à jour réussie'),
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Service non trouvé'),
            new OA\Response(response: 401, description: 'Accès non autorisé')
        ]
    )]
    public function update(Request $request, Service $entity = null): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PatchService');

        if (!$entity) {
            return $this->json(['code' => 404, 'message' => 'Service non trouvé.'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        $this->functionService->validate($data);

        try {
            // Gestion des relations
            $idChefService = !empty($data['idChefService'])
                ? $this->userRepository->find($data['idChefService'])
                : $entity->getChefService();

            $idServiceParent = !empty($data['idServiceParent'])
                ? $this->serviceRepository->find($data['idServiceParent'])
                : $entity->getIdServiceParent();

            $data['chefService'] = $idChefService;
            $data['idServiceParent'] = $idServiceParent;
            if (isset($data['isDirection'])) {
                $data['direction'] = (bool) $data['isDirection'];
            }

            if (isset($data['isVisibleInTransmission'])) {
                $data['visibleInTransmission'] = (bool) $data['isVisibleInTransmission'];
            }       
            // Mise à jour de l'entité
            $entity = $this->crudService->patchEntity($entity, $data);

            return $this->json([
                'code' => 200,
                'message' => 'Mise à jour réussie',
                'data' => $entity
            ], 200, [], ['groups' => 'Get:Service']);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}
