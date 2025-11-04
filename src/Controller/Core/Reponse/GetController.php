<?php

namespace App\Controller\Core\Reponse;

use App\Repository\Cour\ReponseRepository;
use App\Repository\Cour\PieceJointeRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reponse")]
class GetController extends AbstractController
{
    public function __construct(
        private ReponseRepository $reponseRepository,
        private PieceJointeRepository $pieceJointeRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/reponse/{id}', name: 'app_core_reponse_get', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[OA\Get(
        path: '/core/reponse/{id}',
        summary: 'Récupérer une réponse par son ID',
        tags: ['Reponse'],
        description: "Retourne les détails complets d'une réponse, incluant ses pièces jointes.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Réponse récupérée avec succès.'),
            new OA\Response(response: 404, description: 'Réponse non trouvée.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function show(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetReponse');

        $reponse = $this->reponseRepository->find($id);

        if (!$reponse) {
            return $this->json(['code' => 404, 'message' => 'Réponse non trouvée.'], 404);
        }

        // 📎 Récupérer les pièces jointes
        $piecesJointes = $this->pieceJointeRepository->findBy([
            'idParent' => $reponse->getId(),
            'typeParent' => 'Reponse',
            'isDelete' => false
        ]);

        $responseData = [
            'id' => $reponse->getId(),
            'courrier' => $reponse->getIdCourrier() ?  [
                'id' => $reponse->getIdCourrier()->getId(),
                'numero' => $reponse->getIdCourrier()->getNumero(),
                'reference' => $reponse->getIdCourrier()->getReference(),
                'objet' => $reponse->getIdCourrier()->getObjet(),
                'commentaire' => $reponse->getIdCourrier()->getCommentaire(),
                'dateArrivee' => $reponse->getIdCourrier()->getDateArrivee()?->format('Y-m-d'),
                'dateEnregistrement' => $reponse->getIdCourrier()->getDateEnregistrement()?->format('Y-m-d H:i:s'),
                'typeCourrier' => [
                    'id' => $reponse->getIdCourrier()->getTypeCourrier()?->getId(),
                    'nom' => $reponse->getIdCourrier()->getTypeCourrier()?->getNom(),
                ],
                'provenance' => [
                    'id' => $reponse->getIdCourrier()->getIdProvenance()?->getId(),
                    'nom' => $reponse->getIdCourrier()->getIdProvenance()?->getNom(),
                ],
                'priorite' => $reponse->getIdCourrier()->getPriorite(),
            ]: null,
            'typeReponse' => $reponse->getTypeReponse(),
            'objet' => $reponse->getObjet(),
            'commentairePublic' => $reponse->getCommentairePublic(),
            'serviceDestinataire' => [
                'id' => $reponse->getIdServiceDestinataire()?->getId(),
                'nom' => $reponse->getIdServiceDestinataire()?->getNom(),
                'sigle' => $reponse->getIdServiceDestinataire()?->getSigle(),
            ],
            'redacteur' => [
                'id' => $reponse->getIdRedacteur()?->getId(),
                'username' => $reponse->getIdRedacteur()?->getUsername(),
                'fullName' => $reponse->getIdRedacteur()?->getFullName(),
                'email' => $reponse->getIdRedacteur()?->getEmail(),
            ],
            'dateReponse' => $reponse->getDateReponse()?->format('Y-m-d H:i:s'),
            'piecesJointes' => array_map(fn($pj) => [
                'id' => $pj->getId(),
                'nom' => $pj->getNom(),
                'chemin' => $pj->getChemin(),
                'type' => $pj->getType(),
                'createdAt' => $pj->getCreatedAt()?->format('Y-m-d H:i:s'),
            ], $piecesJointes),
            'createdAt' => $reponse->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $reponse->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];

        return $this->json($responseData, 200);
    }
}