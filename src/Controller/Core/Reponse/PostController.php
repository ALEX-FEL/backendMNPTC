<?php

namespace App\Controller\Core\Reponse;

use App\Entity\Cour\Reponse;
use App\Entity\Cour\PieceJointe;
use App\Repository\Cour\CourrierRepository;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\UserRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reponse")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CourrierRepository $courrierRepository,
        private ServiceRepository $serviceRepository,
        private UserRepository $userRepository,
    ) {}

    #[Route('/core/reponse', name: 'app_core_reponse_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/reponse',
        summary: 'Créer une nouvelle réponse avec pièces jointes',
        tags: ['Reponse'],
        description: "Crée une réponse et upload les fichiers joints en une seule requête.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'idCourrier', type: 'integer', example: 5, description: 'ID du courrier'),
                        new OA\Property(property: 'typeReponse', type: 'string', example: 'Réponse officielle'),
                        new OA\Property(property: 'objet', type: 'string', example: 'RE: Demande de budget'),
                        new OA\Property(property: 'commentairePublic', type: 'string', example: 'Voici notre réponse'),
                        new OA\Property(property: 'idServiceDestinataire', type: 'integer', example: 3),
                        new OA\Property(property: 'idRedacteur', type: 'integer', example: 2, description: 'Optionnel, sinon utilisateur connecté'),
                        new OA\Property(property: 'dateReponse', type: 'string', format: 'date', example: '2025-02-14'),
                        new OA\Property(
                            property: 'piecesJointes[]',
                            type: 'array',
                            items: new OA\Items(type: 'string', format: 'binary'),
                            description: 'Fichiers à joindre (optionnel)'
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Réponse créée avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'message', type: 'string', example: 'Réponse créée avec succès'),
                        new OA\Property(property: 'piecesJointesCount', type: 'integer', example: 3),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function create(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PostReponse');

        $data = $request->request->all();
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // 🔹 Résolution des relations
            if (!empty($data['idCourrier'])) {
            $courrier = $this->courrierRepository->find($data['idCourrier']);
            if (!$courrier) {
                return $this->json(['code' => 404, 'message' => 'Courrier introuvable.'], 404);
            }
            $data['idCourrier'] = $courrier;
            }else{
                $data['idCourrier'] = null;
            }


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
            } else {
                $data['idRedacteur'] = $this->getUser();
            }

            // 🔹 Date de réponse automatique si non fournie
            if (empty($data['dateReponse'])) {
                $data['dateReponse'] = new \DateTime();
            } elseif (is_string($data['dateReponse'])) {
                $data['dateReponse'] = new \DateTime($data['dateReponse']);
            }

            // 💾 Créer la Reponse
            $reponse = new Reponse();
            $reponse = $this->crudService->postEntity($reponse, $data);

            // 📎 Gérer les fichiers uploadés avec FileService
            $uploadedCount = 0;
            if (!empty($request->files->get('piecesJointes'))) {
                foreach ($request->files->get('piecesJointes') as $file) {
                    $filePath = $this->fileService->uploadFile(
                        $this->getParameter('app_uploads_courrier_piece_directory'),
                        $file
                    );

                    if ($filePath) {
                        $piece = new PieceJointe();
                        $piece->setNom($file->getClientOriginalName());
                        $piece->setChemin($this->getParameter('app_uploads_courrier_piece') . $filePath);
                        $piece->setType($file->getClientMimeType());
                        $piece->setIdParent($reponse->getId());
                        $piece->setTypeParent('Reponse');

                        $this->crudService->postEntity($piece, []);
                        $uploadedCount++;
                    }
                }
            }

            return $this->json([
                'id' => $reponse->getId(),
                'message' => 'Réponse créée avec succès',
                'piecesJointesCount' => $uploadedCount
            ], 201);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}