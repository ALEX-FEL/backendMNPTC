<?php

namespace App\Controller\Core\Courrier;

use App\Repository\Cour\CourrierRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private CourrierRepository $courrierRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/courrier', name: 'app_core_courrier_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/core/courrier',
        summary: 'Lister les courriers entrants avec filtres et pagination',
        description: 'Retourne la liste des courriers entrants filtrés par date, catégorie, type, priorité, année, etc.',
        tags: ['CourrierArrive'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'order_by', in: 'query', required: false, description: 'Specify the sort direction relative to the creation date. Use "ASC" or "DESC".', schema: new OA\Schema(type: 'string', enum: ['DESC', 'ASC'], default: 'DESC')),
            new OA\Parameter(name: 'start_date', in: 'query', required: false, description: 'Filter from this date (format: YYYY-MM-DD HH:MM:SS).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'end_date', in: 'query', required: false, description: 'Filter to this date (format: YYYY-MM-DD HH:MM:SS).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date', in: 'query', required: false, description: 'Filter on specific arrival date (format: YYYY-MM-DD).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'categorie', in: 'query', required: false, description: 'Filter by the category ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'type_courrier', in: 'query', required: false, description: 'Filter by the courrier type ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'priorite', in: 'query', required: false, description: 'Filter by priority.', schema: new OA\Schema(type: 'string', enum: ['Basse', 'Moyenne', 'Haute'])),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'The page number for pagination.', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'The number of items per page. 0 to retrieve all.', schema: new OA\Schema(type: 'integer', default: 10)),
            new OA\Parameter(name: 'is_delete', in: 'query', required: false, description: 'Filter deleted courriers.', schema: new OA\Schema(type: 'boolean', default: false)),
            new OA\Parameter(name: 'search', in: 'query', required: false, description: 'Search string in reference, objet, commentaire, etc.', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'year', in: 'query', required: false, description: 'Filter by year of arrival.', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liste des courriers récupérée avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'page', type: 'integer', example: 1),
                        new OA\Property(property: 'limit', type: 'integer', example: 10),
                        new OA\Property(property: 'total', type: 'integer', example: 45),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'reference', type: 'string', example: 'CA-00045/2025'),
                                    new OA\Property(property: 'objet', type: 'string', example: 'Demande de subvention'),
                                    new OA\Property(property: 'priorite', type: 'string', example: 'Haute'),
                                    new OA\Property(property: 'statut', type: 'string', example: 'Transmis'),
                                    new OA\Property(property: 'dateArrivee', type: 'string', format: 'date-time', example: '2025-02-14T09:30:00+00:00'),
                                    new OA\Property(property: 'dateEnregistrement', type: 'string', format: 'date-time', example: '2025-02-14T08:15:00+00:00'),
                                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2025-02-14T08:15:00+00:00'),
                                    new OA\Property(property: 'idServiceTraitant', type: 'string', example: 'Service Financier'),
                                    new OA\Property(property: 'idCreateur', type: 'string', example: 'Jean Dupont'),
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function list(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetCourrierCollection');

        $filters = [
            'order_by' => $request->query->get('order_by', 'DESC'),
            'start_date' => $request->query->get('start_date'),
            'end_date' => $request->query->get('end_date'),
            'date' => $request->query->get('date'),
            'categorie' => $request->query->get('categorie'),
            'type_courrier' => $request->query->get('type_courrier'),
            'priorite' => $request->query->get('priorite'),
            'is_delete' => filter_var($request->query->get('is_delete', false), FILTER_VALIDATE_BOOLEAN),
            'search' => $request->query->get('search'),
            'year' => $request->query->get('year'),
            'page' => max(1, (int)$request->query->get('page', 1)),
            'limit' => (int)$request->query->get('limit', 10),
        ];

        $queryBuilder = $this->courrierRepository->createQueryBuilder('c')
            ->leftJoin('c.idServiceTraitant', 's')
            ->leftJoin('c.idCreateur', 'u')
            ->addSelect('s', 'u')
            ->where('c.isDelete = :isDelete')
            ->setParameter('isDelete', $filters['is_delete']);

        // 🔍 Recherche texte
        if (!empty($filters['search'])) {
            $queryBuilder->andWhere('LOWER(c.search) LIKE LOWER(:search)')
                         ->setParameter('search', '%' . trim($filters['search']) . '%');
        }

        // 📆 Filtres de date (basés sur dateArrivee)
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $queryBuilder->andWhere('c.dateArrivee BETWEEN :start AND :end')
                         ->setParameter('start', new \DateTime($filters['start_date']))
                         ->setParameter('end', new \DateTime($filters['end_date']));
        } elseif (!empty($filters['date'])) {
            $start = new \DateTime($filters['date'] . ' 00:00:00');
            $end = new \DateTime($filters['date'] . ' 23:59:59');
            $queryBuilder->andWhere('c.dateArrivee BETWEEN :start AND :end')
                         ->setParameter('start', $start)
                         ->setParameter('end', $end);
        } elseif (!empty($filters['year'])) {
            $start = new \DateTime($filters['year'] . '-01-01 00:00:00');
            $end = new \DateTime($filters['year'] . '-12-31 23:59:59');
            $queryBuilder->andWhere('c.dateArrivee BETWEEN :start AND :end')
                         ->setParameter('start', $start)
                         ->setParameter('end', $end);
        }

        // 🧩 Filtres additionnels
        if (!empty($filters['priorite'])) {
            $queryBuilder->andWhere('c.priorite = :priorite')
                         ->setParameter('priorite', $filters['priorite']);
        }
        if (!empty($filters['categorie'])) {
            $queryBuilder->andWhere('c.idCategorie = :categorie')
                         ->setParameter('categorie', $filters['categorie']);
        }
        if (!empty($filters['type_courrier'])) {
            $queryBuilder->andWhere('c.idTypeCourrier = :type')
                         ->setParameter('type', $filters['type_courrier']);
        }

        // 🔄 Tri
        $queryBuilder->orderBy('c.createdAt', $filters['order_by']);

        // 📄 Pagination
        $limit = $filters['limit'];
        $page = $filters['page'];
        $total = (clone $queryBuilder)->select('COUNT(c.id)')->getQuery()->getSingleScalarResult();

        if ($limit > 0) {
            $queryBuilder->setMaxResults($limit)->setFirstResult(($page - 1) * $limit);
        }

        $results = $queryBuilder->getQuery()->getResult();

        $data = array_map(fn($c) => [
            'id' => $c->getId(),
            'numero' => $c->getNumero(),
            'reference' => $c->getReference(),
            'objet' => $c->getObjet(),
            'priorite' => $c->getPriorite(),
            'statut' => $c->getStatut(),
            'dateArrivee' => $c->getDateArrivee()?->format('Y-m-d H:i:s'),
            'dateEnregistrement' => $c->getDateEnregistrement()?->format('Y-m-d H:i:s'),
            'createdAt' => $c->getCreatedAt()?->format('Y-m-d H:i:s'), // ✅ Ajout du champ createdAt
            'idServiceTraitant' => $c->getIdServiceTraitant()?->getNom(),
            'categorieProvenance' => $c->getIdProvenance()?->getIdCategorie()?->getNom(),
            'typeCourrier' => $c->getTypeCourrier()?->getNom(),
            'IdProvenance' => $c->getIdProvenance()?->getNom(),
            'idCreateur' => $c->getIdCreateur()?->getFullName(),
            'isConfidentiel' => $c->isConfidentiel(),
        ], $results);

        return $this->json([
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'data' => $data
        ], 200);
    }
}
