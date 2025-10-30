<?php

namespace App\Controller\Core\Courrier;

use App\Entity\Cour\Courrier;
use App\Entity\Cour\Transmission;
use App\Repository\Core\TypeCourrierRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\ServiceRepository;
use App\Repository\Core\CorrespondantRepository;
use App\Repository\Cour\CourrierRepository;
use App\Repository\Cour\TransmissionRepository;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class PatchController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FileService $fileService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private UserRepository $userRepository,
        private ServiceRepository $serviceRepository,
        private CorrespondantRepository $correspondantRepository,
        private CourrierRepository $courrierRepository,
        private TransmissionRepository $transmissionRepository,
        private TypeCourrierRepository $typeCourrierRepository,
        private EntityManagerInterface $em
    ) {}

    #[Route('/core/courrier/{id<([1-9][0-9]*)>}', name: 'app_core_courrier_patch', methods: ['POST'])]
    #[OA\Post(
        path: '/core/courrier/{id}',
        summary: 'Met à jour un courrier entrant existant',
        tags: ['CourrierArrive'],
        description: "Met à jour un courrier entrant et synchronise sa transmission correspondante.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Identifiant du courrier', schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                        new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'Mise à jour du courrier'),
                        new OA\Property(property: 'priorite', type: 'string', example: 'Haute'),
                        new OA\Property(property: 'dateArrivee', type: 'string', format: 'date', example: '2025-02-14'),
                        new OA\Property(property: 'idProvenance', type: 'integer', example: 1),
                        new OA\Property(property: 'idServiceTraitant', type: 'integer', example: 3),
                        new OA\Property(property: 'idCreateur', type: 'integer', example: 2),
                        new OA\Property(property: 'typeCourrier', type: 'integer', example: 1, description: 'ID du type de courrier a enregistrer'),
                        new OA\Property(property: 'typeTransfert', type: 'string', example: 'Direct'),
                        new OA\Property(property: 'document', type: 'string', format: 'binary', description: 'Fichier principal du courrier'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200, 
                description: 'Courrier mis à jour avec succès.',
                content: new OA\MediaType(
                    mediaType: 'application/json',
                    schema: new OA\Schema(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'message', type: 'string', example: 'Courrier mis à jour avec succès'),
                            new OA\Property(
                                property: 'courrier',
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 24),
                                    new OA\Property(property: 'numero', type: 'string', example: 'MINEPIA/2025/GEN/005', description: 'NCA: Numéro automatique du courrier'),
                                    new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                                    new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                                    new OA\Property(property: 'commentaire', type: 'string', example: 'Lettre prioritaire', description: 'NCA: Commentaire du courrier'),
                                    new OA\Property(property: 'priorite', type: 'string', example: 'Haute'),
                                    new OA\Property(property: 'isConfidentiel', type: 'boolean', example: false, description: 'NCA: Statut confidentiel'),
                                    new OA\Property(property: 'dateArrivee', type: 'string', format: 'date', example: '2025-02-14'),
                                    new OA\Property(property: 'dateEnregistrement', type: 'string', format: 'date-time', example: '2025-02-14 00:00:00', description: 'NCA: Date d\'enregistrement'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Transmis'),
                                    new OA\Property(property: 'serviceTraitant', type: 'string', example: 'cellule bureau courrier entrant'),
                                    new OA\Property(property: 'isGeled', type: 'boolean', example: false, description: 'NCA: Statut gelé'),
                                    new OA\Property(property: 'typeTransfert', type: 'string', example: 'Direct'),
                                    new OA\Property(property: 'document', type: 'string', example: '', description: 'URL du document principal'),
                                    new OA\Property(property: 'bordereauRemise', type: 'string', nullable: true, example: null, description: 'NCA: Bordereau de remise'),
                                    new OA\Property(property: 'dateRemiseEffective', type: 'string', format: 'date-time', nullable: true, example: null, description: 'NCA: Date de remise effective'),
                                    new OA\Property(property: 'dateCloture', type: 'string', format: 'date-time', nullable: true, example: null, description: 'NCA: Date de clôture'),
                                    new OA\Property(property: 'telephone', type: 'string', nullable: true, example: null, description: 'NCA: Téléphone'),
                                    new OA\Property(property: 'email', type: 'string', nullable: true, example: null, description: 'NCA: Email'),
                                    new OA\Property(property: 'adresse', type: 'string', nullable: true, example: null, description: 'NCA: Adresse'),
                                    new OA\Property(property: 'typeCourrier', type: 'string', nullable: true, example: null, description: 'NCA: Type de courrier'),
                                    new OA\Property(
                                        property: 'idProvenance',
                                        type: 'array',
                                        description: 'NCA: Liste des provenances',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                                new OA\Property(property: 'nom', type: 'string', example: 'Correspondant externe')
                                            ]
                                        )
                                    ),
                                    new OA\Property(
                                        property: 'idCreateur',
                                        type: 'object',
                                        nullable: true,
                                        description: 'NCA: Informations du créateur',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 2),
                                            new OA\Property(property: 'nom', type: 'string', example: 'Jean Dupont')
                                        ]
                                    )
                                ]
                            )
                        ]
                    )
                )
            ),
            new OA\Response(response: 404, description: 'Courrier non trouvé.'),
            new OA\Response(response: 400, description: 'Erreur de validation.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.'),
            new OA\Response(response: 500, description: 'Erreur serveur interne.')
        ]
    )]
    public function update(Request $request, int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'PatchCourrier');

        $courrier = $this->courrierRepository->find($id);

        if (!$courrier) {
            return $this->json(['code' => 404, 'message' => 'Courrier non trouvé.'], 404);
        }

        $data = array_merge($request->request->all(), $request->files->all());
        $this->functionService->validate($data);
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        try {
            // Gestion du fichier principal
            if ($request->files->get('document')) {
                $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_courrier_directory'), $request->files->get('document'));
                if ($filePath) {
                    $data['document'] = $this->getParameter('app_uploads_courrier_public_path') . $filePath;
                }
            }

            // Relations principales
            if (!empty($data['idProvenance'])) {
                $data['idProvenance'] = $this->correspondantRepository->find($data['idProvenance']);
            }
            
            if (!empty($data['typeCourrier'])) {
                $data['typeCourrier'] = $this->typeCourrierRepository->find($data['typeCourrier']);
            }
            if (!empty($data['idServiceTraitant'])) {
                $data['idServiceTraitant'] = $this->serviceRepository->find($data['idServiceTraitant']);
            }
            if (!empty($data['idCreateur'])) {
                $data['idCreateur'] = $this->userRepository->find($data['idCreateur']);
            }

            // Mettre à jour le courrier
            $data['statut'] = 'Transmis';
            $updatedCourrier = $this->crudService->patchEntity($courrier, $data);

            // Vérifier et remplacer la transmission existante
            $existingTransmission = $this->transmissionRepository->findOneBy(['idCourrier' => $courrier]);

            if ($existingTransmission) {
                $this->em->remove($existingTransmission);
                $this->em->flush();
            }

            $newTransmission = new Transmission();
            $newTransmission->setIdCourrier($courrier)
                ->setIdEmetteur($data['idCreateur'])
                ->setIdServiceDestinataire($data['idServiceTraitant'])
                ->setTypeTransfert($data['typeTransfert'] ?? 'Direct')
                ->setDateInstruction($courrier->getDateEnregistrement() ?? new \DateTime())
                ->setInstruction('Transmission automatique suite à mise à jour.')
                ->setAccuseReception(false);

            $this->em->persist($newTransmission);
            $this->em->flush();

        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // NCA: Ajout des champs manquants dans la sérialisation de la réponse
        return $this->json([
            'message' => 'Courrier mis à jour avec succès',
            'courrier' => [
                'id' => $courrier->getId(),
                'numero' => $courrier->getNumero(), // NCA: Ajout du numéro
                'reference' => $courrier->getReference(),
                'objet' => $courrier->getObjet(),
                'commentaire' => $courrier->getCommentaire(), // NCA: Ajout du commentaire
                'priorite' => $courrier->getPriorite(),
                'isConfidentiel' => $courrier->isConfidentiel(), // NCA: Correction - utiliser isConfidentiel() au lieu de getIsConfidentiel()
                'dateArrivee' => $courrier->getDateArrivee()?->format('Y-m-d'),
                'dateEnregistrement' => $courrier->getDateEnregistrement()?->format('Y-m-d H:i:s'), // NCA: Ajout de la date d'enregistrement
                'statut' => $courrier->getStatut(),
                'serviceTraitant' => $courrier->getIdServiceTraitant()?->getNom(),
                'isGeled' => $courrier->isGeled(), // NCA: Correction - utiliser isGeled() au lieu de getIsGeled()
                'typeTransfert' => $courrier->getTypeTransfert(),
                'document' => $courrier->getDocument(),
                'bordereauRemise' => $courrier->getBordereauRemise(), // NCA: Ajout du bordereau de remise
                'dateRemiseEffective' => $courrier->getDateRemiseEffective()?->format('Y-m-d H:i:s'), // NCA: Ajout de la date de remise effective
                'dateCloture' => $courrier->getDateCloture()?->format('Y-m-d H:i:s'), // NCA: Ajout de la date de clôture
                'telephone' => $courrier->getTelephone(), // NCA: Ajout du téléphone
                'email' => $courrier->getEmail(), // NCA: Ajout de l'email
                'adresse' => $courrier->getAdresse(), // NCA: Ajout de l'adresse
                'typeCourrier' => $courrier->getTypeCourrier()?->getLibelle(), // NCA: Ajout du type de courrier
                'idProvenance' => $courrier->getIdProvenance() ? $courrier->getIdProvenance()->map(function($p) {
                    return [
                        'id' => $p->getId(),
                        'nom' => $p->getNom()
                    ];
                })->toArray() : [], // NCA: Ajout des provenances
                'idCreateur' => $courrier->getIdCreateur() ? [
                    'id' => $courrier->getIdCreateur()->getId(),
                    'nom' => $courrier->getIdCreateur()->getFirstName() . ' ' . $courrier->getIdCreateur()->getLastName()
                ] : null, // NCA: Ajout du créateur
            ]
        ], 200);
    }
}
