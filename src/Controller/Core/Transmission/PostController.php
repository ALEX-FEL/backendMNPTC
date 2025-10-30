<?php

namespace App\Controller\Core\Transmission;

use App\Entity\Cour\Transmission;
use App\Repository\Cour\CourrierRepository;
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
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CourrierRepository $courrierRepository,
        private ServiceRepository $serviceRepository,
        private UserRepository $userRepository,
    ) {}

    #[Route('/core/transmission', name: 'app_core_transmission_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/transmission',
        summary: 'Créer une nouvelle transmission',
        tags: ['Transmission'],
        description: "Transmet un courrier à un service destinataire.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['idCourrier', 'idServiceDestinataire'],
                properties: [
                    new OA\Property(property: 'idCourrier', type: 'integer', example: 5, description: 'ID du courrier'),
                    new OA\Property(property: 'idServiceDestinataire', type: 'integer', example: 7, description: 'ID du service destinataire'),
                    new OA\Property(property: 'idEmetteur', type: 'integer', example: 2, description: 'ID de l\'émetteur (optionnel)'),
                    new OA\Property(property: 'structuresCopie', type: 'array', items: new OA\Items(type: 'string'), example: ['Service A', 'Service B']),
                    new OA\Property(property: 'instruction', type: 'string', example: 'À traiter en urgence'),
                    new OA\Property(property: 'delaiTraitement', type: 'integer', example: 5, description: 'Délai en jours'),
                    new OA\Property(property: 'typeTransfert', type: 'string', example: 'Pour traitement'),
                    new OA\Property(property: 'statut', type: 'string', example: 'En cours'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Transmission créée avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'message', type: 'string', example: 'Transmission créée avec succès'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function create(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PostTransmission');

        $data = json_decode($request->getContent(), true);
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // 🔹 Résolution des relations
            if (empty($data['idCourrier'])) {
                return $this->json(['code' => 400, 'message' => 'Le courrier est requis.'], 400);
            }

            $courrier = $this->courrierRepository->find($data['idCourrier']);
            if (!$courrier) {
                return $this->json(['code' => 404, 'message' => 'Courrier introuvable.'], 404);
            }
            $data['idCourrier'] = $courrier;

            if (empty($data['idServiceDestinataire'])) {
                return $this->json(['code' => 400, 'message' => 'Le service destinataire est requis.'], 400);
            }

            $serviceDestinataire = $this->serviceRepository->find($data['idServiceDestinataire']);
            if (!$serviceDestinataire) {
                return $this->json(['code' => 404, 'message' => 'Service destinataire introuvable.'], 404);
            }
            $data['idServiceDestinataire'] = $serviceDestinataire;

            // 🔹 Émetteur (optionnel, sinon l'utilisateur connecté)
            if (!empty($data['idEmetteur'])) {
                $emetteur = $this->userRepository->find($data['idEmetteur']);
                if (!$emetteur) {
                    return $this->json(['code' => 404, 'message' => 'Émetteur introuvable.'], 404);
                }
                $data['idEmetteur'] = $emetteur;
            } else {
                $data['idEmetteur'] = $this->getUser();
            }

            // 🔹 Date d'instruction automatique
            $data['dateInstruction'] = new \DateTime();

            // 💾 Sauvegarde
            $transmission = new Transmission();
            $transmission = $this->crudService->postEntity($transmission, $data);

            return $this->json([
                'id' => $transmission->getId(),
                'message' => 'Transmission créée avec succès',
            ], 201);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}