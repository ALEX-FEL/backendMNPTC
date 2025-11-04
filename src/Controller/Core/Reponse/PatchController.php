<?php

namespace App\Controller\Core\Reponse;

use App\Repository\Cour\ReponseRepository;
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

#[OA\Tag(name: "Reponse")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private ReponseRepository $reponseRepository,
        private ServiceRepository $serviceRepository,
        private UserRepository $userRepository,
    ) {}

    #[Route('/core/reponse/{id<([1-9][0-9]*)>}', name: 'app_core_reponse_patch', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/reponse/{id}',
        summary: 'Met à jour une réponse existante',
        tags: ['Reponse'],
        description: "Met à jour les informations d'une réponse (sans toucher aux pièces jointes).",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'typeReponse', type: 'string', example: 'Réponse officielle'),
                    new OA\Property(property: 'objet', type: 'string', example: 'RE: Demande de budget'),
                    new OA\Property(property: 'commentairePublic', type: 'string', example: 'Voici notre réponse'),
                    new OA\Property(property: 'idServiceDestinataire', type: 'integer', example: 3),
                    new OA\Property(property: 'idRedacteur', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Réponse mise à jour avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Réponse mise à jour avec succès'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Réponse non trouvée.'),
            new OA\Response(response: 400, description: 'Erreur de validation.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function update(Request $request, int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PatchReponse');

        $reponse = $this->reponseRepository->find($id);

        if (!$reponse) {
            return $this->json(['code' => 404, 'message' => 'Réponse non trouvée.'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt', 'idCourrier']);

        try {
            // 🔹 Résolution des relations
            if (!empty($data['idServiceDestinataire'])) {
                $serviceDestinataire = $this->serviceRepository->find($data['idServiceDestinataire']);
                if (!$serviceDestinataire) {
                    return $this->json(['code' => 404, 'message' => 'Service destinataire introuvable.'], 404);
                }
                $data['idServiceDestinataire'] = $serviceDestinataire;
            }

            if (!empty($data['idRedacteur'])) {
                $redacteur = $this->userRepository->find($data['idRedacteur']);
                if (!$redacteur) {
                    return $this->json(['code' => 404, 'message' => 'Rédacteur introuvable.'], 404);
                }
                $data['idRedacteur'] = $redacteur;
            }

            // 💾 Mise à jour
            $this->crudService->patchEntity($reponse, $data);

            return $this->json([
                'message' => 'Réponse mise à jour avec succès',
            ], 200);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}