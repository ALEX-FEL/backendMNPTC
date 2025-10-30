<?php

namespace App\Controller\Core\Transmission;

use App\Repository\Cour\TransmissionRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Transmission")]
class GetCollectionController extends AbstractController
{
    public function __construct(
        private TransmissionRepository $transmissionRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/transmission', name: 'app_core_transmission_get_collection', methods: ['GET'])]
    #[OA\Get(
        path: '/core/transmission',
        summary: 'Lister les transmissions avec filtres et pagination',
        description: 'Retourne la liste des transmissions filtrées par courrier, service, date, statut, etc.',
        tags: ['Transmission'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'order_by', in: 'query', required: false, description: 'Sort direction (ASC or DESC).', schema: new OA\Schema(type: 'string', enum: ['DESC', 'ASC'], default: 'DESC')),
            new OA\Parameter(name: 'start_date', in: 'query', required: false, description: 'Filter from this date (format: YYYY-MM-DD HH:MM:SS).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'end_date', in: 'query', required: false, description: 'Filter to this date (format: YYYY-MM-DD HH:MM:SS).', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'courrier', in: 'query', required: false, description: 'Filter by courrier ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'service_destinataire', in: 'query', required: false, description: 'Filter by destination service ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'emetteur', in: 'query', required: false, description: 'Filter by emetteur (user) ID.', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'statut', in: 'query', required: false, description: 'Filter by status.', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type_transfert', in: 'query', required: false, description: 'Filter by type of transfer.', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'accuse_reception', in: 'query', required: false, description: 'Filter by acknowledgment status.', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number.', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Items per page. 0 to retrieve all.', schema: new OA\Schema(type: 'integer', default: 10)),
            new OA\Parameter(name: 'is_delete', in: 'query', required: false, description: 'Filter deleted transmissions.', schema: new OA\Schema(type: 'boolean', default: false)),
            new OA\Parameter(name: 'search', in: 'query', required: false, description: 'Search in instruction, type transfert, etc.', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Liste des transmissions récupérée avec succès.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function list(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetTransmissionCollection');

        $filters = [
            'order_by' => $request->query->get('order_by', 'DESC'),
            'start_date' => $request->query->get('start_date'),
            'end_date' => $request->query->get('end_date'),
            'courrier' => $request->query->get('courrier'),
            'service_destinataire' => $request->query->get('service_destinataire'),
            'emetteur' => $request->query->get('emetteur'),
            'statut' => $request->query->get('statut'),
            'type_transfert' => $request->query->get('type_transfert'),
            'accuse_reception' => $request->query->has('accuse_reception') ? filter_var($request->query->get('accuse_reception'), FILTER_VALIDATE_BOOLEAN) : null,
            'is_delete' => filter_var($request->query->get('is_delete', false), FILTER_VALIDATE_BOOLEAN),
            'search' => $request->query->get('search'),
            'page' => max(1, (int)$request->query->get('page', 1)),
            'limit' => (int)$request->query->get('limit', 10),
        ];

        $queryBuilder = $this->transmissionRepository->createQueryBuilder('t')
            ->leftJoin('t.idCourrier', 'c')
            ->leftJoin('c.typeCourrier', 'tc')
            ->leftJoin('c.idProvenance', 'prov')
            ->leftJoin('t.idServiceDestinataire', 'sd')
            ->leftJoin('t.idEmetteur', 'e')
            ->addSelect('c', 'tc', 'prov', 'sd', 'e')
            ->where('t.isDelete = :isDelete')
            ->setParameter('isDelete', $filters['is_delete']);

        // 🔍 Recherche texte
        if (!empty($filters['search'])) {
            $queryBuilder->andWhere('LOWER(t.search) LIKE LOWER(:search)')
                         ->setParameter('search', '%' . trim($filters['search']) . '%');
        }

        // 📆 Filtres de date
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $queryBuilder->andWhere('t.dateInstruction BETWEEN :start AND :end')
                         ->setParameter('start', new \DateTime($filters['start_date']))
                         ->setParameter('end', new \DateTime($filters['end_date']));
        }

        // 🧩 Filtres additionnels
        if (!empty($filters['courrier'])) {
            $queryBuilder->andWhere('t.idCourrier = :courrier')
                         ->setParameter('courrier', $filters['courrier']);
        }
        if (!empty($filters['service_destinataire'])) {
            $queryBuilder->andWhere('t.idServiceDestinataire = :serviceDestinataire')
                         ->setParameter('serviceDestinataire', $filters['service_destinataire']);
        }
        if (!empty($filters['emetteur'])) {
            $queryBuilder->andWhere('t.idEmetteur = :emetteur')
                         ->setParameter('emetteur', $filters['emetteur']);
        }
        if (!empty($filters['statut'])) {
            $queryBuilder->andWhere('t.statut = :statut')
                         ->setParameter('statut', $filters['statut']);
        }
        if (!empty($filters['type_transfert'])) {
            $queryBuilder->andWhere('t.typeTransfert = :typeTransfert')
                         ->setParameter('typeTransfert', $filters['type_transfert']);
        }
        if ($filters['accuse_reception'] !== null) {
            $queryBuilder->andWhere('t.accuseReception = :accuseReception')
                         ->setParameter('accuseReception', $filters['accuse_reception']);
        }

        // 🔄 Tri
        $queryBuilder->orderBy('t.dateInstruction', $filters['order_by']);

        // 📄 Pagination
        $limit = $filters['limit'];
        $page = $filters['page'];
        $total = (clone $queryBuilder)->select('COUNT(t.id)')->getQuery()->getSingleScalarResult();

        if ($limit > 0) {
            $queryBuilder->setMaxResults($limit)->setFirstResult(($page - 1) * $limit);
        }

        $results = $queryBuilder->getQuery()->getResult();

        $data = array_map(fn($t) => [
            'id' => $t->getId(),
            'courrier' => [
                'id' => $t->getIdCourrier()->getId(),
                'numero' => $t->getIdCourrier()->getNumero(),
                'reference' => $t->getIdCourrier()->getReference(),
                'objet' => $t->getIdCourrier()->getObjet(),
                'dateArrivee' => $t->getIdCourrier()->getDateArrivee()?->format('Y-m-d'),
                'typeCourrier' => $t->getIdCourrier()->getTypeCourrier()?->getNom(),
                'provenance' => $t->getIdCourrier()->getIdProvenance()?->getNom(),
                'priorite' => $t->getIdCourrier()->getPriorite(),
            ],
            'serviceDestinataire' => [
                'id' => $t->getIdServiceDestinataire()?->getId(),
                'nom' => $t->getIdServiceDestinataire()?->getNom(),
                'sigle' => $t->getIdServiceDestinataire()?->getSigle(),
            ],
            'emetteur' => [
                'id' => $t->getIdEmetteur()?->getId(),
                'fullName' => $t->getIdEmetteur()?->getFullName(),
                'email' => $t->getIdEmetteur()?->getEmail(),
            ],
            'structuresCopie' => $t->getStructuresCopie(),
            'dateInstruction' => $t->getDateInstruction()?->format('Y-m-d H:i:s'),
            'instruction' => $t->getInstruction(),
            'delaiTraitement' => $t->getDelaiTraitement(),
            'typeTransfert' => $t->getTypeTransfert(),
            'accuseReception' => $t->isAccuseReception(),
            'statut' => $t->getStatut(),
            'createdAt' => $t->getCreatedAt()?->format('Y-m-d H:i:s'),
        ], $results);

        return $this->json([
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'data' => $data
        ], 200);
    }
}