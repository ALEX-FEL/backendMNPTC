<?php

namespace App\Controller\Core\Courrier;

use App\Entity\Core\Service;
use App\Entity\Cour\Courrier;
use App\Entity\Cour\Transmission;
use App\Entity\Cour\PieceJointe;
use App\Repository\Core\TypeCourrierRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\CorrespondantRepository;
use App\Repository\Cour\CourrierRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CourrierRepository $courrierRepository,
        private UserRepository $userRepository,
        private ServiceRepository $serviceRepository,
        private CorrespondantRepository $correspondantRepository,
        private TypeCourrierRepository $typeCourrierRepository,
    ) {}

    #[Route('/core/courrier', name: 'app_core_courrier_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/courrier',
        summary: 'Créer un courrier entrant et sa première transmission',
        tags: ['CourrierArrive'],
        description: "Crée un courrier entrant avec son document principal, ses pièces jointes et la première transmission automatique.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                        new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'Lettre prioritaire'),
                        new OA\Property(property: 'priorite', type: 'string', example: 'Haute'),
                        new OA\Property(property: 'dateArrivee', type: 'string', format: 'date', example: '2025-02-14'),
                        new OA\Property(property: 'dateEnregistrement', type: 'string', format: 'date', example: '2025-02-14'),
                        new OA\Property(property: 'idProvenance', type: 'integer', example: 5, description: 'ID du correspondant (provenance)'),
                        new OA\Property(property: 'idServiceTraitant', type: 'integer', example: 3, description: 'ID du service traitant'),
                        new OA\Property(property: 'idCreateur', type: 'integer', example: 2, description: 'ID du créateur (utilisateur connecté)'),
                        new OA\Property(property: 'typeCourrier', type: 'integer', example: 1, description: 'ID du type de courrier a enregistrer'),
                        new OA\Property(property: 'typeTransfert', type: 'string', example: 'Direct', description: 'Type de transfert initial'),
                        new OA\Property(property: 'document', type: 'string', format: 'binary', description: 'Document principal du courrier'),
                        new OA\Property(property: 'piecesJointes[]', type: 'array', items: new OA\Items(type: 'string', format: 'binary'), description: 'Autres pièces jointes'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Courrier créé avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                        new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Transmis'),
                        new OA\Property(property: 'document', type: 'string', example: '/uploads/courrier/document/65ff44c4a8b1f.pdf'),
                        new OA\Property(property: 'piecesJointes', type: 'array', items: new OA\Items(type: 'string', example: '/uploads/courrier/pieces/65ff44c4b6f2a.pdf')),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Requête invalide.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function data(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostCourrier');

        $data = array_merge($request->request->all(), $request->files->all());
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // 1️⃣ Création du courrier
            $courrier = new Courrier();

            
            $data['statut'] = 'Transmis';
            // 🔹 Vérification d’existence des entités liées avant d’appeler le service
            $idCreateur = !empty($data['idCreateur']) ? $this->userRepository->find($data['idCreateur']) : null;
            $typeCourrier = !empty($data['typeCourrier']) ? $this->typeCourrierRepository->find($data['typeCourrier']) : null;
            $idProvenance = !empty($data['idProvenance']) ? $this->correspondantRepository->find($data['idProvenance']) : null;
            $idServiceTraitant = !empty($data['idServiceTraitant']) ? $this->serviceRepository->find($data['idServiceTraitant']) : null;
             // 🆕 GÉNÉRATION DU NUMÉRO AUTOMATIQUE AVEC LE SERVICE DU CRÉATEUR
            $serviceCreateur = $idCreateur?->getIdService();
            $numero = $this->genererNumeroCourrier($serviceCreateur);
            $data['numero'] = $numero;
            // // Si une entité liée est manquante → erreur explicite
            // if (!$idCreateur) {
            //     return $this->json(['code' => 404, 'message' => 'Utilisateur (idCreateur) introuvable.'], 404);
            // }
            // if (!$idProvenance) {
            //     return $this->json(['code' => 404, 'message' => 'Correspondant (idProvenance) introuvable.'], 404);
            // }
            // if (!$idServiceTraitant) {
            //     return $this->json(['code' => 404, 'message' => 'Service traitant (idServiceTraitant) introuvable.'], 404);
            // }

            // ⚙️ Affectation après validation
            $data['idCreateur'] = $idCreateur;
            $data['typeCourrier'] = $typeCourrier;
            $data['idProvenance'] = $idProvenance;
            $data['idServiceTraitant'] = $idServiceTraitant;

            // 📂 Document principal
            if ($request->files->get('document')) {
                $filePath = $this->fileService->uploadFile(
                    $this->getParameter('app_uploads_courrier_directory'),
                    $request->files->get('document')
                );
                if ($filePath) {
                    $data['document'] = $this->getParameter('app_uploads_courrier') . $filePath;
                }
            }
            // 🔹 Conversion manuelle des dates
            if (!empty($data['dateArrivee']) && is_string($data['dateArrivee'])) {
                $data['dateArrivee'] = new \DateTimeImmutable($data['dateArrivee']);
            }

            if (!empty($data['dateEnregistrement']) && is_string($data['dateEnregistrement'])) {
                $data['dateEnregistrement'] = new \DateTimeImmutable($data['dateEnregistrement']);
            }


            // 💾 Sauvegarde du courrier
            $courrier = $this->crudService->postEntity($courrier, $data);

            // 2️⃣ Transmission initiale
            $transmission = new Transmission();
            $transmission->setIdCourrier($courrier);
            $transmission->setIdEmetteur($data['idCreateur']);
            $transmission->setIdServiceDestinataire($data['idServiceTraitant']);
            $transmission->setTypeTransfert($data['typeTransfert'] ?? 'Direct');
            $transmission->setDateInstruction($data['dateEnregistrement']);
            $transmission->setStatut('En cours');

            $this->crudService->postEntity($transmission, []);

            // 3️⃣ Gestion des pièces jointes multiples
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
                        $piece->setIdParent($courrier->getId());
                        $piece->setTypeParent('Courrier');

                        $this->crudService->postEntity($piece, []);
                    }
                }
            }

            return $this->json($courrier, 201, [], ['groups' => 'Get:Courrier']);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }


    
    /**
     * Génère un numéro automatique au format MINEPIA/Année/ServiceCourrier/id
     * Utilise le service de l'utilisateur créateur
     */
    private function genererNumeroCourrier(?Service $serviceCreateur): string
    {
        $annee = date('Y');
        $mois = date('m');
        $sigleService = $serviceCreateur?->getSigle() ?: 'GEN';
        
        // Compter le nombre de courriers créés cette année pour ce service du créateur
        $count = $this->courrierRepository->countCourriersForYearAndCreatorService($annee, $serviceCreateur);
        $numeroSequence = $count + 1;
        
        // Format: 2024-02-001
        return sprintf('%s-%s-%03d', $annee, $mois, $numeroSequence);
    }
}
