<?php

namespace App\Controller\Core\Transmission;

use App\Repository\Cour\TransmissionRepository;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Transmission")]
class ToggleAccuseReceptionController extends AbstractController
{
    public function __construct(
        private TransmissionRepository $transmissionRepository,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/transmission/toggle-accuse-reception/{id<([1-9][0-9]*)>}', name: 'app_core_transmission_toggle_accuse_reception', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/transmission/toggle-accuse-reception/{id}',
        summary: 'Basculer l\'accusé de réception',
        description: 'Bascule le statut accuseReception d\'une transmission (true ↔ false).',
        tags: ['Transmission'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Identifiant de la transmission',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Accusé de réception modifié avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Accusé de réception activé.'),
                        new OA\Property(property: 'accuseReception', type: 'boolean', example: true)
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Transmission non trouvée.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function toggle(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ToggleAccuseReception');

        $transmission = $this->transmissionRepository->find($id);

        if (!$transmission) {
            return $this->json(['code' => 404, 'message' => 'Transmission non trouvée.'], 404);
        }

        // 🔄 Basculer accuseReception
        $newStatus = !$transmission->isAccuseReception();
        $this->functionService->updateBooleanField(
            \App\Entity\Cour\Transmission::class, 
            $transmission->getId(), 
            'accuseReception', 
            $newStatus
        );

        return $this->json([
            'code' => 200,
            'message' => $newStatus ? 'Accusé de réception activé.' : 'Accusé de réception désactivé.',
            'accuseReception' => $newStatus
        ], 200);
    }
}