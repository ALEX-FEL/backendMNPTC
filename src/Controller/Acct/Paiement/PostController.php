<?php

namespace App\Controller\Acct\Paiement;

use App\Entity\Acct\Paiement;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Acct\JournalRepository;
use App\Repository\Acct\PaiementRepository;
use App\Repository\Core\UserRepository;
use App\Service\Core\FileService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Paiement")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
        private UserRepository $UserRepository,
        private EngagementRepository $engagementRepository,
        private PaiementRepository $paiementRepository,
        private FileService $fileService,
    ) {
    }

    #[Route('/acct/paiement', name: 'app_acct_paiement_post', methods: ['POST'])]
    #[OA\Post(
        path: '/acct/paiement',
        summary: 'Creates a Paiement resource.',
        tags: ['Paiement'],
        description: "Creates a Paiement resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'numeroBon', type: 'string', example: 'F0011'),
                        new OA\Property(property: 'montantPaiement', type: 'integer', example: 10000),
                        new OA\Property(property: 'engagement', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'string', example: "JSGC"),
                        new OA\Property(property: 'type', type: 'string', example: 'Dépense', description: "'Dépense', 'Recette'"),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'idPiecePaiement', type: 'integer', example: '00011'),
                        new OA\Property(property: 'pieceComptabilise', type: 'string', format: 'binary', description: 'URL of the file'),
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
                        new OA\Property(property: 'numeroBon', type: 'string', example: 'F0011'),
                        new OA\Property(property: 'montantPaiement', type: 'integer', example: 10000),
                        new OA\Property(property: 'engage', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'type', type: 'string', example: 'Dépense', description: "'Dépense', 'Recette'"),
                        new OA\Property(property: 'datePaiement', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'idPiecePaiement', type: 'integer', example: '00011'),
                        new OA\Property(property: 'pieceComptabilise', type: 'string', example: '/uploads/acct/tresorerie/uniqueid.pdf', description: 'URL of the file'),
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
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostPaiement');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        $journalID = (int) $this->journalRepository->findID($data['journal']);
        $SumPaiement = (int) $this->paiementRepository->findSumPaiement($data['engagement']);
        $ValmontantEngage = (int) $this->engagementRepository->findMontant($data['engagement']);
        // $ValDateEngage = (int) $this->engagementRepository->findDate($data['engagement']);
        $SumPaiementtotal = $SumPaiement + $data['montantPaiement'];



        // Gestion de pjFacture
        if ($request->files->get('pieceComptabilise')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_acct_paiement_directory'), $request->files->get('pieceComptabilise'));
            if ($filePath) {
                $data['pieceComptabilise'] = $this->getParameter('app_uploads_acct_paiement') . $filePath;
            }
        }
        // Poster l'entité avec les données reçues
        if ($SumPaiementtotal > $ValmontantEngage) {
            return $this->json(['code' => 400, 'message' => 'Le montant total du paiement dépasse le montant engagé.'], 400);
        }

        // Vérifier que la date de paiement est bien définie et correcte
        if (!empty($data['datePaiement'])) {
            try {
                $datePaiement = new \DateTime($data['datePaiement']); // Conversion en DateTime
            } catch (\Exception $e) {
                return $this->json(['code' => 400, 'message' => 'Format de date invalide pour datePaiement.'], 400);
            }

            // Vérification que la date de paiement est bien antérieure à la date d'engagement
            // if ($datePaiement >= $ValDateEngage) {
            //     return $this->json(['code' => 400, 'message' => 'La date du paiement doit être antérieure à la date de l\'engagement.'], 400);
            // }
        }

        try {
            // Création de l'entité Paiement
            $entity = new Paiement();

            // Associer le journal et l'engagement
            $data['journal'] = $this->journalRepository->find($journalID);
            $data['engagement'] = $this->engagementRepository->find($data['engagement']);

            // Appel du service de création de l'entité
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            // Gestion des erreurs lors de l'enregistrement de l'entité
            return $this->json(['code' => 500, 'message' => 'Erreur lors de la création du paiement: ' . $e->getMessage()], 500);
        }


        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:Paiement']);
    }
}