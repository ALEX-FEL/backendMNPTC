<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\CompteRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Core\UserCompteRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Service\Core\FileService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class PostVirementController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
        private UserRepository $UserRepository,
        private CompteRepository $compteRepository,
        private FileService $fileService,
        private ProjetRepository $projetRepository,
    ) {
    }

    #[Route('/acct/virement', name: 'app_acct_virement_post', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/virement',
        summary: 'Creates a Virement resource.',
        tags: ['Engagement'],
        description: "Creates a Virement resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'compteDebite', type: 'integer', example: 521300),
                        new OA\Property(property: 'compteCredite', type: 'integer', example: 521400),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'compteDebite', type: 'integer', example: 521300),
                        new OA\Property(property: 'compteCredite', type: 'integer', example: 521400),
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
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostVirement');

        // Récupération et nettoyage des données
        $data = array_merge($request->request->all(), $request->files->all());
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // Vérification et récupération du type d'opération
            $typeOperation = $this->compteRepository->findID(585000);
            if (!$typeOperation) {
                return $this->json(['code' => 400, 'message' => 'Type d\'opération invalide.'], 400);
            }
            $compteDebite = $this->compteRepository->findID($data['compteDebite']);
            if (!$compteDebite) {
                return $this->json(['code' => 400, 'message' => 'compteDebite invalide.'], 400);
            }
            $compteCredite = $this->compteRepository->findID($data['compteCredite']);
            if (!$compteCredite) {
                return $this->json(['code' => 400, 'message' => 'compteCredite invalide.'], 400);
            }

            // Vérification et récupération des comptes
            $compteDebite = !empty($data['compteDebite']) ? $this->compteRepository->find($compteDebite) : null;
            $compteCredite = !empty($data['compteCredite']) ? $this->compteRepository->find($compteCredite) : null;
            $typeOperation = !empty($typeOperation) ? $this->compteRepository->find($typeOperation) : null;

            if (!$compteDebite || !$compteCredite) {
                return $this->json(['code' => 400, 'message' => 'Compte débité ou crédité invalide.'], 400);
            }

            // Création de l'entité Engagement
            $entity = new Engagement();
            $data['compteDebite'] = $compteDebite;
            $data['compteCredite'] = $compteCredite;
            $data['typeOperation'] = $typeOperation;
            $data['mntTtc'] = $data['mntHt'] ?? 0; // Vérifier si mntHt est défini
            $data['typeEngage'] = "Virement";
            $data['tier'] = $this->UserRepository->find(2); // À rendre dynamique selon le contexte

            // Sauvegarde de l'entité
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => 'Erreur interne : ' . $e->getMessage()], 500);
        }

        return $this->json($data, 201, [], ['groups' => 'Get:Virement']);
    }

}