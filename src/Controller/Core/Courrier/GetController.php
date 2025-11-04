<?php

namespace App\Controller\Core\Courrier;

use App\Repository\Cour\CourrierRepository;
use App\Repository\Cour\TransmissionRepository;
use App\Repository\Cour\PieceJointeRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class GetController extends AbstractController
{
    public function __construct(
        private CourrierRepository $courrierRepository,
        private TransmissionRepository $transmissionRepository,
        private PieceJointeRepository $pieceJointeRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/courrier/{id}', name: 'app_core_courrier_get', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[OA\Get(
        path: '/core/courrier/{id}',
        summary: 'Récupérer un courrier entrant avec ses transmissions et pièces jointes',
        tags: ['CourrierArrive'],
        description: "Retourne les détails complets d’un courrier entrant, incluant ses transmissions et ses pièces jointes.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du courrier à récupérer',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Courrier récupéré avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                        new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'Lettre prioritaire'),
                        new OA\Property(property: 'priorite', type: 'string', example: 'Haute'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Transmis'),
                        new OA\Property(property: 'dateArrivee', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                        new OA\Property(property: 'dateEnregistrement', type: 'string', format: 'date-time', example: '2025-02-14T09:35:00+00:00'),
                        new OA\Property(property: 'idServiceTraitant', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 3),
                            new OA\Property(property: 'nom', type: 'string', example: 'Service Financier'),
                        ]),
                        new OA\Property(property: 'idCreateur', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 2),
                            new OA\Property(property: 'nomComplet', type: 'string', example: 'Jean Dupont'),
                        ]),
                        new OA\Property(property: 'document', type: 'string', example: '/uploads/courrier/document/CA-00045.pdf'),
                        new OA\Property(property: 'piecesJointes', type: 'array', items: new OA\Items(
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'nom', type: 'string', example: 'Annexe1.pdf'),
                                new OA\Property(property: 'chemin', type: 'string', example: '/uploads/courrier/pieces/annexe1.pdf'),
                                new OA\Property(property: 'type', type: 'string', example: 'application/pdf'),
                            ]
                        )),
                        new OA\Property(property: 'transmissions', type: 'array', items: new OA\Items(
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 5),
                                new OA\Property(property: 'dateInstruction', type: 'string', format: 'date-time', example: '2025-02-14T09:40:00+00:00'),
                                new OA\Property(property: 'instruction', type: 'string', example: 'À traiter en priorité.'),
                                new OA\Property(property: 'typeTransfert', type: 'string', example: 'Direct'),
                                new OA\Property(property: 'statut', type: 'string', example: 'En cours'),
                                new OA\Property(property: 'idServiceDestinataire', type: 'object', properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 3),
                                    new OA\Property(property: 'nom', type: 'string', example: 'Service Financier')
                                ]),
                                new OA\Property(property: 'idEmetteur', type: 'object', properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 2),
                                    new OA\Property(property: 'nomComplet', type: 'string', example: 'Jean Dupont')
                                ])
                            ]
                        )),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Courrier non trouvé.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function getCourrier(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetCourrier');

        $courrier = $this->courrierRepository->find($id);

        if (!$courrier) {
            return $this->json(['code' => 404, 'message' => 'Courrier non trouvé.'], 404);
        }

        // Récupération des transmissions et pièces jointes
        $transmissions = $this->transmissionRepository->findBy(['idCourrier' => $courrier]);
        $piecesJointes = $this->pieceJointeRepository->findBy(['idParent' => $courrier->getId(), 'typeParent' => 'Courrier']);

        // Structuration manuelle pour Swagger (plutôt que serializer brut)
        $responseData = [
            'id' => $courrier->getId(),
            'numero' => $courrier->getNumero(),
            'reference' => $courrier->getReference(),
            'objet' => $courrier->getObjet(),
            'commentaire' => $courrier->getCommentaire(),
            'priorite' => $courrier->getPriorite(),
            'statut' => $courrier->getStatut(),
            'isConfidentiel' => $courrier->isConfidentiel(),
            'categorieProvenance' => $courrier->getIdProvenance()?->getIdCategorie()?->getNom(),
            'typeCourrier' => $courrier->getTypeCourrier()?->getNom(),
            'dateArrivee' => $courrier->getDateArrivee()?->format('Y-m-d H:i:s'),
            'dateEnregistrement' => $courrier->getDateEnregistrement()?->format('Y-m-d H:i:s'),
            'idServiceTraitant' => [
                'id' => $courrier->getIdServiceTraitant()?->getId(),
                'nom' => $courrier->getIdServiceTraitant()?->getNom(),
            ],
            'idCreateur' => [
                'id' => $courrier->getIdCreateur()?->getId(),
                'nomComplet' => $courrier->getIdCreateur()?->getFullName(),
            ],
            'document' => $courrier->getDocument(),
            'piecesJointes' => array_map(fn($p) => [
                'nom' => $p->getNom(),
                'chemin' => $p->getChemin(),
                'type' => $p->getType(),
            ], $piecesJointes),
            'transmissions' => array_map(fn($t) => [
                'id' => $t->getId(),
                'dateInstruction' => $t->getDateInstruction()?->format('Y-m-d H:i:s'),
                'instruction' => $t->getInstruction(),
                'typeTransfert' => $t->getTypeTransfert(),
                'statut' => $t->getStatut(),
                'idServiceDestinataire' => [
                    'id' => $t->getIdServiceDestinataire()?->getId(),
                    'nom' => $t->getIdServiceDestinataire()?->getNom(),
                ],
                'idEmetteur' => [
                    'id' => $t->getIdEmetteur()?->getId(),
                    'nomComplet' => $t->getIdEmetteur()?->getFullName(),
                ],
            ], $transmissions)
        ];

        return $this->json($responseData, 200);
    }
}
