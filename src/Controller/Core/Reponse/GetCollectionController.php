<?php

namespace App\Controller\Core\Reponse;

use App\Repository\Cour\ReponseRepository;
use App\Repository\Cour\PieceJointeRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reponse")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private ReponseRepository $reponseRepository,
        private PieceJointeRepository $pieceJointeRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/reponse', name: 'app_core_reponse_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/core/reponse',
        summary: 'Lister les réponses avec filtres et pagination',
        description: 'Retourne la liste des réponses filtrées, incluant leurs pièces jointes.',
        tags: ['Reponse'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'order_by', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['DESC', 'ASC'], default: 'DESC')),
            new OA\Parameter(name: 'start_date', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'end_date', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'courrier', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'service_destinataire', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'redacteur', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'type_reponse', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 10)),
            new OA\Parameter(name: 'is_delete', in: 'query', required: false, schema: new OA\Schema(type: 'boolean', default: false)),
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Liste des réponses récupérée avec succès.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function list(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetReponseCollection');

        $filters = [
            'order_by' => $request->query->get('order_by', 'DESC'),
            'start_date' => $request->query->get('start_date'),
            'end_date' => $request->query->get('end_date'),
            'courrier' => $request->query->get('courrier'),
            'service_destinataire' => $request->query->get('service_destinataire'),
            'redacteur' => $request->query->get('redacteur'),
            'type_reponse' => $request->query->get('type_reponse'),
            'is_delete' => filter_var($request->query->get('is_delete', false), FILTER_VALIDATE_BOOLEAN),
            'search' => $request->query->get('search'),
            'page' => max(1, (int)$request->query->get('page', 1)),
            'limit' => (int)$request->query->get('limit', 10),
        ];

        $queryBuilder = $this->reponseRepository->createQueryBuilder('r')
            ->leftJoin('r.idCourrier', 'c')
            ->leftJoin('c.typeCourrier', 'tc')
            ->leftJoin('c.idProvenance', 'prov')
            ->leftJoin('r.idServiceDestinataire', 'sd')
            ->leftJoin('r.idRedacteur', 'red')
            ->addSelect('c', 'tc', 'prov', 'sd', 'red')
            ->where('r.isDelete = :isDelete')
            ->setParameter('isDelete', $filters['is_delete']);

        // 🔍 Recherche
        if (!empty($filters['search'])) {
            $queryBuilder->andWhere('LOWER(r.search) LIKE LOWER(:search)')
                         ->setParameter('search', '%' . trim($filters['search']) . '%');
        }

        // 📆 Filtres de date
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $queryBuilder->andWhere('r.dateReponse BETWEEN :start AND :end')
                         ->setParameter('start', new \DateTime($filters['start_date']))
                         ->setParameter('end', new \DateTime($filters['end_date']));
        }

        // 🧩 Filtres additionnels
        if (!empty($filters['courrier'])) {
            $queryBuilder->andWhere('r.idCourrier = :courrier')
                         ->setParameter('courrier', $filters['courrier']);
        }
        if (!empty($filters['service_destinataire'])) {
            $queryBuilder->andWhere('r.idServiceDestinataire = :serviceDestinataire')
                         ->setParameter('serviceDestinataire', $filters['service_destinataire']);
        }
        if (!empty($filters['redacteur'])) {
            $queryBuilder->andWhere('r.idRedacteur = :redacteur')
                         ->setParameter('redacteur', $filters['redacteur']);
        }
        if (!empty($filters['type_reponse'])) {
            $queryBuilder->andWhere('r.typeReponse = :typeReponse')
                         ->setParameter('typeReponse', $filters['type_reponse']);
        }

        // 🔄 Tri
        $queryBuilder->orderBy('r.dateReponse', $filters['order_by']);

        // 📄 Pagination
        $limit = $filters['limit'];
        $page = $filters['page'];
        $total = (clone $queryBuilder)->select('COUNT(r.id)')->getQuery()->getSingleScalarResult();

        if ($limit > 0) {
            $queryBuilder->setMaxResults($limit)->setFirstResult(($page - 1) * $limit);
        }

        $results = $queryBuilder->getQuery()->getResult();

        $data = array_map(function($r) {
            // 📎 Récupérer les pièces jointes
            $piecesJointes = $this->pieceJointeRepository->findBy([
                'idParent' => $r->getId(),
                'typeParent' => 'Reponse',
                'isDelete' => false
            ]);

            return [
                'id' => $r->getId(),
                'courrier' => $r->getIdCourrier() ? [
                    'id' => $r->getIdCourrier()?->getId(),
                    'numero' => $r->getIdCourrier()?->getNumero(),
                    'reference' => $r->getIdCourrier()?->getReference(),
                    'objet' => $r->getIdCourrier()?->getObjet(),
                    'dateArrivee' => $r->getIdCourrier()?->getDateArrivee()?->format('Y-m-d'),
                    'typeCourrier' => $r->getIdCourrier()?->getTypeCourrier()?->getNom(),
                    'provenance' => $r->getIdCourrier()?->getIdProvenance()?->getNom(),
                ] : null,
                'typeReponse' => $r->getTypeReponse(),
                'objet' => $r->getObjet(),
                'commentairePublic' => $r->getCommentairePublic(),
                'serviceDestinataire' => [
                    'id' => $r->getIdServiceDestinataire()?->getId(),
                    'nom' => $r->getIdServiceDestinataire()?->getNom(),
                    'sigle' => $r->getIdServiceDestinataire()?->getSigle(),
                ],
                'redacteur' => [
                    'id' => $r->getIdRedacteur()?->getId(),
                    'fullName' => $r->getIdRedacteur()?->getFullName(),
                    'email' => $r->getIdRedacteur()?->getEmail(),
                ],
                'dateReponse' => $r->getDateReponse()?->format('Y-m-d H:i:s'),
                'piecesJointes' => array_map(fn($pj) => [
                    'id' => $pj->getId(),
                    'nom' => $pj->getNom(),
                    'chemin' => $pj->getChemin(),
                    'type' => $pj->getType(),
                ], $piecesJointes),
                'createdAt' => $r->getCreatedAt()?->format('Y-m-d H:i:s'),
            ];
        }, $results);

        return $this->json([
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'data' => $data
        ], 200);
    }
}