<?php
 
namespace App\Controller\Core\Courrier;

use App\Entity\Cour\Courrier;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class ParcoursController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker
    ) {}

    #[Route('/courrier/{id}/parcours', name: 'app_courrier_parcours', methods: ['GET'])]
    #[OA\Get(
        path: '/courrier/{id}/parcours',
        summary: 'Récupérer le parcours complet d\'un courrier',
        description: 'Retourne toutes les informations de traçabilité d\'un courrier avec une timeline chronologique complète',
        tags: ['CourrierArrive'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du courrier',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Parcours du courrier récupéré avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'courrier',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer'),
                                new OA\Property(property: 'numero', type: 'string'),
                                new OA\Property(property: 'objet', type: 'string'),
                            ]
                        ),
                        new OA\Property(
                            property: 'timeline',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'date', type: 'string', format: 'date-time'),
                                    new OA\Property(property: 'type', type: 'string', enum: ['creation', 'transmission', 'reponse', 'cloture', 'classement']),
                                    new OA\Property(property: 'details', type: 'object'),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Courrier non trouvé'),
            new OA\Response(response: 401, description: 'Accès non autorisé')
        ]
    )]
    public function getParcours(Courrier $courrier = null): Response
    {
        
    //   $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetCourrier');

        if (!$courrier || $courrier->isDelete()) {
            return $this->json(['code' => 404, 'message' => 'Courrier non trouvé.'], 404);
        }

        try {
            // ✅ INFORMATIONS DU COURRIER
            $courrierData = [
                'id' => $courrier->getId(),
                'numero' => $courrier->getNumero(),
                'objet' => $courrier->getObjet(),
                'reference' => $courrier->getReference(),
                'statut' => $courrier->getStatut(),
                'priorite' => $courrier->getPriorite(),
                'isConfidentiel' => $courrier->isConfidentiel(),
                'isGeled' => $courrier->isGeled(),
            ];

            // ✅ CONSTRUIRE LA TIMELINE CHRONOLOGIQUE
            $timeline = [];

            // 1️⃣ CRÉATION DU COURRIER
            $timeline[] = [
                'date' => $courrier->getCreatedAt()?->format('Y-m-d H:i:s'),
                'dateTimestamp' => $courrier->getCreatedAt()?->getTimestamp() ?? 0,
                'type' => 'creation',
                'details' => [
                    'dateArrivee' => $courrier->getDateArrivee()?->format('Y-m-d H:i:s'),
                    'dateEnregistrement' => $courrier->getDateEnregistrement()?->format('Y-m-d H:i:s'),
                    'createur' => $courrier->getIdCreateur() 
                        ? $courrier->getIdCreateur()->getFirstName() . ' ' . $courrier->getIdCreateur()->getLastName()
                        : null,
                    'service' => $courrier->getIdServiceTraitant()?->getNom(),
                    'provenance' => $courrier->getIdProvenance()?->getNom(),
                    'categorie' => $courrier->getTypeCourrier()?->getNom(),
                ]
            ];

            // 2️⃣ TRANSMISSIONS
            foreach ($courrier->getTransmissions() as $transmission) {
                if (!$transmission->isDelete()) {
                    $dateRef = $transmission->getDateInstruction() ?? $transmission->getCreatedAt();
                    
                    $timeline[] = [
                        'date' => $dateRef?->format('Y-m-d H:i:s'),
                        'dateTimestamp' => $dateRef?->getTimestamp() ?? 0,
                        'type' => 'transmission',
                        'details' => [
                            'id' => $transmission->getId(),
                            'destinataire' => $transmission->getIdServiceDestinataire()?->getNom(),
                            'emetteur' => $transmission->getIdEmetteur()
                                ? $transmission->getIdEmetteur()->getFirstName() . ' ' . $transmission->getIdEmetteur()->getLastName()
                                : null,
                            'instruction' => $transmission->getInstruction(),
                            'typeTransfert' => $transmission->getTypeTransfert(),
                            'delaiTraitement' => $transmission->getDelaiTraitement(),
                            'statut' => $transmission->getStatut(),
                            'accuseReception' => $transmission->isAccuseReception(),
                            'structuresCopie' => $transmission->getStructuresCopie(),
                        ]
                    ];
                }
            }

            // 3️⃣ RÉPONSES
            foreach ($courrier->getReponses() as $reponse) {
                if (!$reponse->isDelete()) {
                    $dateRef = $reponse->getDateReponse() ?? $reponse->getCreatedAt();
                    
                    $timeline[] = [
                        'date' => $dateRef?->format('Y-m-d H:i:s'),
                        'dateTimestamp' => $dateRef?->getTimestamp() ?? 0,
                        'type' => 'reponse',
                        'details' => [
                            'id' => $reponse->getId(),
                            'auteur' => $reponse->getIdRedacteur()
                                ? $reponse->getIdRedacteur()->getFirstName() . ' ' . $reponse->getIdRedacteur()->getLastName()
                                : null,
                            'typeReponse' => $reponse->getTypeReponse(),
                            'objet' => $reponse->getObjet(),
                            'commentaire' => $reponse->getCommentairePublic(),
                            'serviceDestinataire' => $reponse->getIdServiceDestinataire()?->getNom(),
                        ]
                    ];
                }
            }

            // 4️⃣ CLÔTURE (si le courrier est clôturé)
            if ($courrier->getDateCloture()) {
                $timeline[] = [
                    'date' => $courrier->getDateCloture()->format('Y-m-d H:i:s'),
                    'dateTimestamp' => $courrier->getDateCloture()->getTimestamp(),
                    'type' => 'cloture',
                    'details' => [
                        'message' => 'Courrier clôturé',
                    ]
                ];
            }

            // 5️⃣ CLASSEMENT (si le courrier est gelé/classé)
            if ($courrier->isGeled()) {
                $timeline[] = [
                    'date' => $courrier->getUpdatedAt()?->format('Y-m-d H:i:s'),
                    'dateTimestamp' => $courrier->getUpdatedAt()?->getTimestamp() ?? 0,
                    'type' => 'classement',
                    'details' => [
                        'message' => 'Courrier classé',
                    ]
                ];
            }

            // ✅ TRIER LA TIMELINE PAR ORDRE CHRONOLOGIQUE
            usort($timeline, function($a, $b) {
                return $a['dateTimestamp'] <=> $b['dateTimestamp'];
            });

            // Supprimer les timestamps (utilisés uniquement pour le tri)
            foreach ($timeline as &$event) {
                unset($event['dateTimestamp']);
            }

            // ✅ STATISTIQUES
            $statistiques = [
                'nombreEvenements' => count($timeline),
                'nombreTransmissions' => count(array_filter($timeline, fn($e) => $e['type'] === 'transmission')),
                'nombreReponses' => count(array_filter($timeline, fn($e) => $e['type'] === 'reponse')),
                'estCloture' => $courrier->getDateCloture() !== null,
                'estClasse' => $courrier->isGeled(),
            ];

            return $this->json([
                'courrier' => $courrierData,
                'timeline' => $timeline,
                'statistiques' => $statistiques,
            ]);

        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
    }
}