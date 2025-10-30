<?php

namespace App\Controller\Core\Transmission;

use App\Repository\Cour\TransmissionRepository;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\UserRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Transmission")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private TransmissionRepository $transmissionRepository,
        private ServiceRepository $serviceRepository,
        private UserRepository $userRepository,
    ) {}

    #[Route('/core/transmission/{id<([1-9][0-9]*)>}', name: 'app_core_transmission_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/transmission/{id}',
        summary: 'Met à jour une transmission existante',
        tags: ['Transmission'],
        description: "Met à jour les informations d'une transmission (instruction, statut, etc.).",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant de la transmission', schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'idServiceDestinataire', type: 'integer', example: 7),
                    new OA\Property(property: 'idEmetteur', type: 'integer', example: 2),
                    new OA\Property(property: 'structuresCopie', type: 'array', items: new OA\Items(type: 'string')),
                    new OA\Property(property: 'instruction', type: 'string', example: 'Mise à jour de l\'instruction'),
                    new OA\Property(property: 'delaiTraitement', type: 'integer', example: 3),
                    new OA\Property(property: 'typeTransfert', type: 'string', example: 'Pour information'),
                    new OA\Property(property: 'accuseReception', type: 'boolean', example: true),
                    new OA\Property(property: 'statut', type: 'string', example: 'Traité'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Transmission mise à jour avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Transmission mise à jour avec succès'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Transmission non trouvée.'),
            new OA\Response(response: 400, description: 'Erreur de validation.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function update(Request $request, int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PatchTransmission');

        $transmission = $this->transmissionRepository->find($id);

        if (!$transmission) {
            return $this->json(['code' => 404, 'message' => 'Transmission non trouvée.'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt', 'idCourrier', 'dateInstruction']);

        try {
            // 🔹 Résolution des relations
            if (!empty($data['idServiceDestinataire'])) {
                $serviceDestinataire = $this->serviceRepository->find($data['idServiceDestinataire']);
                if (!$serviceDestinataire) {
                    return $this->json(['code' => 404, 'message' => 'Service destinataire introuvable.'], 404);
                }
                $data['idServiceDestinataire'] = $serviceDestinataire;
            }

            if (!empty($data['idEmetteur'])) {
                $emetteur = $this->userRepository->find($data['idEmetteur']);
                if (!$emetteur) {
                    return $this->json(['code' => 404, 'message' => 'Émetteur introuvable.'], 404);
                }
                $data['idEmetteur'] = $emetteur;
            }

            // 💾 Mise à jour
            $this->crudService->patchEntity($transmission, $data);

            return $this->json([
                'message' => 'Transmission mise à jour avec succès',
            ], 200);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}