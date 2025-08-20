<?php

namespace App\Controller\Forms\ChampForms;

use App\Entity\Forms\ListeForms;
use App\Entity\Forms\ValeurChamp;
use App\Repository\Core\DepartementRepository as CoreDepartementRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Forms\ListeFormsRepository;
use App\Repository\Forms\ValeurChampRepository;
use App\Repository\Projet\ProjetRepository;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[OA\Tag(name: "Formulaire")]
class SubmissionController extends AbstractController
{
    private $valeurChampRepository;
    private $listeFormsRepository;
    private $entityManager;
    private $departementRepository;
    private $projetRepository;
    private $userRepository;
    private $logger;

    public function __construct(
        ValeurChampRepository $valeurChampRepository,
        ListeFormsRepository $listeFormsRepository,
        EntityManagerInterface $entityManager,
        CoreDepartementRepository $departementRepository,
        ProjetRepository $projetRepository,
        UserRepository $userRepository,
        LoggerInterface $logger
    ) {
        $this->valeurChampRepository = $valeurChampRepository;
        $this->listeFormsRepository = $listeFormsRepository;
        $this->entityManager = $entityManager;
        $this->departementRepository = $departementRepository;
        $this->projetRepository = $projetRepository;
        $this->userRepository = $userRepository;
        $this->logger = $logger;
    }

    #[OA\Patch(
        path: '/forms/submissions/{submissionId}/delete',
        summary: 'Supprimer logiquement une soumission par submissionId',
        description: 'Marque une soumission comme supprimée (isDelete = true) sans la supprimer physiquement de la base de données.',
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'submissionId',
                in: 'path',
                required: true,
                description: 'UUID de la soumission à supprimer logiquement',
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Soumission supprimée logiquement avec succès', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Soumission supprimée logiquement avec succès')])),
            new OA\Response(response: 404, description: 'Soumission non trouvée', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'error', type: 'string', example: 'Soumission non trouvée')])),
            new OA\Response(response: 403, description: 'Accès refusé', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'error', type: 'string', example: 'Accès refusé')])),
            new OA\Response(response: 401, description: 'Non autorisé', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'error', type: 'string', example: 'Non autorisé')])),
        ]
    )]
    #[Route('/forms/submissions/{submissionId}/delete', name: 'submission_delete_logical', methods: ['PATCH'])]
    public function deleteLogical(string $submissionId): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $valeurs = $this->valeurChampRepository->createQueryBuilder('vf')
            ->where('vf.submissionId = :submissionId')
            ->andWhere('vf.isDelete = :isDelete')
            ->setParameter('submissionId', $submissionId)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();

        if (empty($valeurs)) {
            return $this->json(['error' => 'Soumission non trouvée'], Response::HTTP_NOT_FOUND);
        }

        foreach ($valeurs as $valeur) {
            $valeur->setDelete(true);
            $this->entityManager->persist($valeur);
        }

        $this->entityManager->flush();

        return $this->json(['success' => true, 'message' => 'Success 200: Delete logical successfully.'], Response::HTTP_OK);
    }

    
    
    #[Route('/forms/submissions/user/{userId}', name: 'submission_user_list', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/submissions/user/{userId}',
        summary: 'Lister les soumissions liées à un utilisateur',
        description: 'Récupère les soumissions envoyées par un utilisateur (type=sent) ou reçues comme approbateur/validateur (type=received), avec filtres optionnels. Inclut les avis, décisions, un résumé du statut des décisions (visa) et les informations du soumissionnaire.',
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, description: 'ID de l\'utilisateur', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'type', in: 'query', required: true, description: 'Type de soumissions : "sent" pour les soumissions envoyées, "received" pour les soumissions reçues comme approbateur/validateur', schema: new OA\Schema(type: 'string', enum: ['sent', 'received'], example: 'sent')),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Numéro de page pour la pagination', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1, example: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Nombre d\'éléments par page (0 pour désactiver la pagination)', schema: new OA\Schema(type: 'integer', minimum: 0, default: 10, example: 10)),
            new OA\Parameter(name: 'search', in: 'query', required: false, description: 'Terme de recherche dans les valeurs des champs', schema: new OA\Schema(type: 'string', example: 'Dupont')),
            new OA\Parameter(name: 'order_by', in: 'query', required: false, description: 'Ordre de tri des résultats (ASC ou DESC)', schema: new OA\Schema(type: 'string', enum: ['ASC', 'DESC'], default: 'DESC', example: 'DESC')),
            new OA\Parameter(name: 'is_delete', in: 'query', required: false, description: 'Filtrer par état de suppression : true pour les soumissions supprimées, false pour les non supprimées', schema: new OA\Schema(type: 'string', enum: ['true', 'false'], default: 'false', example: 'false')),
            new OA\Parameter(name: 'start_date', in: 'query', required: false, description: 'Date de début pour filtrer les soumissions (format YYYY-MM-DD)', schema: new OA\Schema(type: 'string', format: 'date', example: '2025-01-01')),
            new OA\Parameter(name: 'end_date', in: 'query', required: false, description: 'Date de fin pour filtrer les soumissions (format YYYY-MM-DD)', schema: new OA\Schema(type: 'string', format: 'date', example: '2025-12-31')),
            new OA\Parameter(name: 'date', in: 'query', required: false, description: 'Date spécifique pour filtrer les soumissions (format YYYY-MM-DD)', schema: new OA\Schema(type: 'string', format: 'date', example: '2025-06-13')),
            new OA\Parameter(name: 'year', in: 'query', required: false, description: 'Année spécifique pour filtrer les soumissions (format YYYY)', schema: new OA\Schema(type: 'string', example: '2025')),
            new OA\Parameter(name: 'formulaire', in: 'query', required: false, description: 'ID du formulaire pour filtrer les soumissions', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liste des soumissions récupérée avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'submissions',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'submission_id', type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                                    new OA\Property(
                                        property: 'formulaire',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'name', type: 'string', example: 'Formulaire de test')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'soumissionnaire',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', nullable: true, example: 1),
                                            new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Jean Dupont')
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'responses',
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'label', type: 'string', example: 'Nom'),
                                                new OA\Property(property: 'valeur', type: 'string', nullable: true, example: 'Jean Dupont')
                                            ]
                                        )
                                    ),
                                    new OA\Property(
                                        property: 'avis',
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                                new OA\Property(property: 'name', type: 'string', example: 'Dupont Jean'),
                                                new OA\Property(property: 'status', type: 'string', example: 'Favorable'),
                                                new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'OK'),
                                                new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-06-23T17:46:32+00:00')
                                            ]
                                        )
                                    ),
                                    new OA\Property(
                                        property: 'decisions',
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 2),
                                                new OA\Property(property: 'name', type: 'string', example: 'Martin Paul'),
                                                new OA\Property(property: 'status', type: 'string', example: 'En Attente'),
                                                new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'Validé'),
                                                new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-06-23T17:46:32+00:00')
                                            ]
                                        )
                                    ),
                                    new OA\Property(
                                        property: 'visa',
                                        type: 'string',
                                        enum: ['Accord', 'Refus', 'Partiel', 'En Attente', 'Aucun'],
                                        example: 'En Attente'
                                    )
                                ]
                            )
                        ),
                        new OA\Property(property: 'total_items', type: 'integer', example: 1),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'total_pages', type: 'integer', example: 1)
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Type invalide',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Type doit être "received" ou "sent"')
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Accès refusé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Accès refusé')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Non autorisé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Non autorisé')
                    ]
                )
            )
        ]
    )]
    public function listUserSubmissions(int $userId, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $this->logger->debug('Début de listUserSubmissions', [
            'userId' => $userId,
            'query' => $request->query->all()
        ]);

        $submissionType = $request->query->get('type');
        if (!in_array($submissionType, ['received', 'sent'])) {
            $this->logger->warning('Type invalide', ['type' => $submissionType]);
            return $this->json(['error' => 'Type doit être "received" ou "sent"'], Response::HTTP_BAD_REQUEST);
        }

        $queryBuilder = $this->valeurChampRepository->createQueryBuilder('vf')
            ->leftJoin('vf.formulaire', 'f')
            ->leftJoin('vf.champFormulaire', 'cf')
            ->where('vf.submissionId IS NOT NULL')
            ->andWhere('f.isDelete = false');

        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = strtoupper((string) $request->query->get('order_by', 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $isDelete = $request->query->get('is_delete', 'false');
        $startDate = (string) $request->query->get('start_date');
        $endDate = (string) $request->query->get('end_date');
        $date = (string) $request->query->get('date');
        $year = (string) $request->query->get('year');
        $formulaire = (int) $request->query->get('formulaire');

        if ($limit === 0) {
            $limit = null;
        }

        if ($search) {
            $queryBuilder->andWhere('vf.valeur LIKE :search')
                ->setParameter('search', "%$search%");
        }

        if ($startDate) {
            try {
                $queryBuilder->andWhere('vf.createdAt >= :startDate')
                    ->setParameter('startDate', new \DateTime($startDate));
            } catch (\Exception $e) {
                $this->logger->warning('Format de start_date invalide', ['start_date' => $startDate]);
                return $this->json(['error' => 'Format de start_date invalide'], Response::HTTP_BAD_REQUEST);
            }
        }

        if ($endDate) {
            try {
                $queryBuilder->andWhere('vf.createdAt <= :endDate')
                    ->setParameter('endDate', new \DateTime($endDate));
            } catch (\Exception $e) {
                $this->logger->warning('Format de end_date invalide', ['end_date' => $endDate]);
                return $this->json(['error' => 'Format de end_date invalide'], Response::HTTP_BAD_REQUEST);
            }
        }

        if ($date) {
            try {
                $queryBuilder->andWhere('vf.createdAt BETWEEN :dateStart AND :dateEnd')
                    ->setParameter('dateStart', new \DateTime($date . ' 00:00:01'))
                    ->setParameter('dateEnd', new \DateTime($date . ' 23:59:59'));
            } catch (\Exception $e) {
                $this->logger->warning('Format de date invalide', ['date' => $date]);
                return $this->json(['error' => 'Format de date invalide'], Response::HTTP_BAD_REQUEST);
            }
        }

        if ($year) {
            if (!preg_match('/^\d{4}$/', $year)) {
                $this->logger->warning('Format d\'année invalide', ['year' => $year]);
                return $this->json(['error' => 'Format d\'année invalide'], Response::HTTP_BAD_REQUEST);
            }
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");
            $queryBuilder
                ->andWhere('vf.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear);
        }

        if ($formulaire) {
            $queryBuilder->andWhere('f.id = :formulaire')
                ->setParameter('formulaire', $formulaire);
        }

        if ($isDelete === 'false') {
            $queryBuilder->andWhere('vf.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete === 'true') {
            $queryBuilder->andWhere('vf.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        try {
            if ($submissionType === 'sent') {
                $this->logger->debug('Traitement type=sent', ['userId' => $userId]);
                $queryBuilder->andWhere('vf.soumissionnaire = :userId')
                    ->setParameter('userId', $userId);
            } else {
                $this->logger->debug('Traitement type=received', ['userId' => $userId]);

                $forms = $this->listeFormsRepository->createQueryBuilder('lf')
                    ->select('lf.id, lf.Approbateurs, lf.Validateurs')
                    ->getQuery()
                    ->getResult();

                $this->logger->debug('Formulaires récupérés', [
                    'userId' => $userId,
                    'forms_count' => count($forms),
                    'form_ids' => array_column($forms, 'id')
                ]);

                $formIds = [];
                foreach ($forms as $form) {
                    $approbateurs = [];
                    $validateurs = [];

                    if (is_array($form['Approbateurs'])) {
                        $approbateurs = array_filter($form['Approbateurs'], 'is_int');
                    } elseif (is_string($form['Approbateurs']) && !empty($form['Approbateurs'])) {
                        try {
                            $decoded = json_decode($form['Approbateurs'], true);
                            $approbateurs = is_array($decoded) ? array_filter($decoded, 'is_int') : [];
                        } catch (\JsonException $e) {
                            $this->logger->warning('JSON invalide pour approbateurs', [
                                'form_id' => $form['id'],
                                'approbateurs' => substr($form['Approbateurs'], 0, 100),
                                'exception' => $e->getMessage()
                            ]);
                        }
                    }

                    if (is_array($form['Validateurs'])) {
                        $validateurs = array_filter($form['Validateurs'], 'is_int');
                    } elseif (is_string($form['Validateurs']) && !empty($form['Validateurs'])) {
                        try {
                            $decoded = json_decode($form['Validateurs'], true);
                            $validateurs = is_array($decoded) ? array_filter($decoded, 'is_int') : [];
                        } catch (\JsonException $e) {
                            $this->logger->warning('JSON invalide pour validateurs', [
                                'form_id' => $form['id'],
                                'validateurs' => substr($form['Validateurs'], 0, 100),
                                'exception' => $e->getMessage()
                            ]);
                        }
                    }

                    // Ajouter les approbateurs supplémentaires depuis ValeurChamp.approbateursExtra
                    $valeurChamps = $this->valeurChampRepository->findBy(['formulaire' => $form['id']]);
                    foreach ($valeurChamps as $valeurChamp) {
                        $extra = $valeurChamp->getApprobateursExtra() ?? [];
                        if (isset($extra['posteSup']) && is_numeric($extra['posteSup'])) {
                            $approbateurs[] = (int)$extra['posteSup'];
                        }
                        if (isset($extra['chefDepartement']) && is_numeric($extra['chefDepartement'])) {
                            $approbateurs[] = (int)$extra['chefDepartement'];
                        }
                    }
                    $approbateurs = array_unique($approbateurs);

                    if (in_array($userId, $approbateurs) || in_array($userId, $validateurs)) {
                        $formIds[] = $form['id'];
                    }
                }

                $formIds = array_unique(array_filter($formIds, 'is_int'));
                $this->logger->debug('Formulaires filtrés', [
                    'userId' => $userId,
                    'formIds' => $formIds
                ]);

                if (empty($formIds)) {
                    $this->logger->info('Aucun formulaire trouvé pour l\'utilisateur', ['userId' => $userId]);
                    return $this->json([
                        'submissions' => [],
                        'total_items' => 0,
                        'current_page' => $page,
                        'total_pages' => 1
                    ], Response::HTTP_OK);
                }

                $queryBuilder->andWhere('f.id IN (:formIds)')
                    ->setParameter('formIds', $formIds);
            }

            $countQueryBuilder = clone $queryBuilder;
            $totalItems = (int) $countQueryBuilder
                ->select('COUNT(DISTINCT vf.submissionId)')
                ->getQuery()
                ->getSingleScalarResult();

            $this->logger->debug('Total soumissions', ['total_items' => $totalItems]);

            if ($limit !== null) {
                $queryBuilder->setFirstResult(($page - 1) * $limit)
                    ->setMaxResults($limit);
            }
            $queryBuilder->orderBy('vf.createdAt', $orderBy);
            $items = $queryBuilder->getQuery()->getResult();

            $this->logger->debug('Soumissions récupérées', ['items_count' => count($items)]);
            $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

            $groupedSubmissions = [];
            $formulaireFields = [];
            foreach ($items as $valeur) {
                $submissionId = $valeur->getSubmissionId();
                if (!$submissionId) {
                    $this->logger->warning('SubmissionId manquant', [
                        'valeur_id' => $valeur->getId(),
                        'formulaire_id' => $valeur->getFormulaire()?->getId()
                    ]);
                    continue;
                }

                if ($valeur->isDelete() && $isDelete !== 'true') {
                    continue;
                }

                $champ = $valeur->getChampFormulaire();
                if (!$champ) {
                    $this->logger->warning('ChampFormulaire manquant', [
                        'submissionId' => $submissionId,
                        'valeur_id' => $valeur->getId()
                    ]);
                    continue;
                }

                $formulaire = $valeur->getFormulaire();
                if (!$formulaire) {
                    $this->logger->warning('Formulaire manquant', ['submissionId' => $submissionId]);
                    continue;
                }

                $formulaireId = $formulaire->getId();
                $nomChamp = $champ->getName();
                $labelChamp = $champ->getLabel() ?? 'Champ inconnu';
                $fieldType = $champ->getType() ?? 'text';
                $idChamp = $champ->getId() ?? 'Champ inconnu';

                if (!isset($formulaireFields[$formulaireId])) {
                    $formulaireFields[$formulaireId] = [];
                }
                $formulaireFields[$formulaireId][$nomChamp] = [
                    'label' => $labelChamp,
                    'type' => $fieldType,
                    'idChamp' => $idChamp
                ];

                $val = $valeur->getValeur();
                $createdAt = $valeur->getCreatedAt() ? $valeur->getCreatedAt()->format(\DateTimeInterface::ATOM) : null;

                if (!is_scalar($val) && $val !== null) {
                    try {
                        $val = json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                    } catch (\JsonException $e) {
                        $this->logger->warning('Échec de la conversion JSON', [
                            'submissionId' => $submissionId,
                            'valeur' => substr((string) $val, 0, 100),
                            'exception' => $e->getMessage()
                        ]);
                        $val = '';
                    }
                }
                $val = (string) ($val ?? '');

                if (in_array($champ->getType(), ['relation', 'relation_multiple'])) {
                    $relatedTo = $champ->getRelatedTo();
                    $repo = match ($relatedTo) {
                        'Departement' => $this->departementRepository,
                        'Projet' => $this->projetRepository,
                        'Personnel' => $this->userRepository,
                        default => null
                    };
                
                    if ($repo && $val) {
                        $ids = array_filter(explode(';', $val), 'is_numeric');
                        $val = array_filter(array_map(function ($id) use ($repo, $relatedTo) {
                            $item = $repo->find((int) $id);
                            if (!$item) {
                                return null;
                            }
                            $name = match ($relatedTo) {
                                'Departement' => $item->getNameDepartement() ?? '',
                                'Projet' => $item->getName() ?? '',
                                'Personnel' => ($item->getLastName() ?? '') . ' ' . ($item->getFirstName() ?? ''),
                                default => ''
                            };
                            if ($name === '') {
                                return null;
                            }
                            return [
                                'id' => (int) $id,
                                'name' => $name
                            ];
                        }, $ids));
                    } else {
                        $val = []; 
                    }
                }

                if (in_array($champ->getType(), ['select_multiple'])) {
                    $val = implode(';', array_filter(explode(';', $val)));
                }

                if (!isset($groupedSubmissions[$submissionId])) {
                    $approbateurs = $this->listeFormsRepository->getApprobateurs($formulaire);
                    $validateurs = $this->listeFormsRepository->getValidateurs($formulaire);
                    $soumissionnaire = $valeur->getSoumissionnaire();

                    // Ajouter les approbateurs supplémentaires depuis ValeurChamp.approbateursExtra
                    $approbateursIds = array_map(function($user) { return $user->getId(); }, $approbateurs);
                    $valeurChamps = $this->valeurChampRepository->findBy([
                        'formulaire' => $formulaire,
                        'submissionId' => $submissionId
                    ]);
                    foreach ($valeurChamps as $valeurChamp) {
                        $extra = $valeurChamp->getApprobateursExtra() ?? [];
                        if (isset($extra['posteSup']) && is_numeric($extra['posteSup'])) {
                            $approbateursIds[] = (int)$extra['posteSup'];
                        }
                        if (isset($extra['chefDepartement']) && is_numeric($extra['chefDepartement'])) {
                            $approbateursIds[] = (int)$extra['chefDepartement'];
                        }
                    }
                    $approbateursIds = array_unique($approbateursIds);
                    $approbateurs = array_map(function($id) {
                        return $this->userRepository->find($id);
                    }, $approbateursIds);
                    $approbateurs = array_filter($approbateurs);

                    $groupedSubmissions[$submissionId] = [
                        'submission_id' => $submissionId,
                        'created_at' => $createdAt,
                        'formulaire' => [
                            'id' => $formulaire->getId(),
                            'name' => $formulaire->getNom()
                        ],
                        'soumissionnaire' => $soumissionnaire ? [
                            'id' => $soumissionnaire->getId(),
                            'name' => ($soumissionnaire->getLastName() ?? '')
                        ] : ['id' => null, 'name' => null],
                        'responses' => [],
                        'avis' => array_map(function ($user) {
                            return [
                                'id' => $user->getId(),
                                'name' => ($user->getLastName() ?? ''),
                                'status' => 'En Attente',
                                'commentaire' => null,
                                'date' => null
                            ];
                        }, $approbateurs),
                        'decisions' => array_map(function ($user) {
                            return [
                                'id' => $user->getId(),
                                'name' => ($user->getLastName() ?? ''),
                                'status' => 'En Attente',
                                'commentaire' => null,
                                'date' => null
                            ];
                        }, $validateurs),
                        'visa' => 'Aucun'
                    ];
                }

                $groupedSubmissions[$submissionId]['responses'][$nomChamp] = [
                    'label' => $labelChamp,
                    'valeur' => $val,
                    'type' => $fieldType,
                    'idChamp' => $idChamp,
                ];

                $existingAvis = $valeur->getAvis() ?? [];
                foreach ($existingAvis as $avisEntry) {
                    $personnelId = $avisEntry['personnel'];
                    $avisType = $avisEntry['type'] ?? 'Avis';
                    if ($avisType === 'Avis') {
                        foreach ($groupedSubmissions[$submissionId]['avis'] as &$avis) {
                            if ($avis['id'] == $personnelId) {
                                $avis['status'] = $avisEntry['avis'];
                                $avis['commentaire'] = $avisEntry['commentaire'] ?? null;
                                $avis['date'] = $avisEntry['date'] ?? null;
                                break;
                            }
                        }
                    } elseif ($avisType === 'Decision') {
                        foreach ($groupedSubmissions[$submissionId]['decisions'] as &$decision) {
                            if ($decision['id'] == $personnelId) {
                                $decision['status'] = $avisEntry['avis'];
                                $decision['commentaire'] = $avisEntry['commentaire'] ?? null;
                                $decision['date'] = $avisEntry['date'] ?? null;
                                break;
                            }
                        }
                    }
                }

                // Calculer le statut visa
                $decisions = $groupedSubmissions[$submissionId]['decisions'];
                if (empty($decisions)) {
                    $groupedSubmissions[$submissionId]['visa'] = 'Aucun';
                } elseif (in_array('En Attente', array_column($decisions, 'status'))) {
                    $groupedSubmissions[$submissionId]['visa'] = 'En Attente';
                } else {
                    $statuses = array_column($decisions, 'status');
                    if (in_array('Refus', $statuses) || in_array('Défavorable', $statuses) || in_array('Rejet', $statuses)) {
                        $groupedSubmissions[$submissionId]['visa'] = 'Refus';
                    } elseif (count(array_unique($statuses)) === 1 && in_array($statuses[0], ['Accord', 'Favorable'])) {
                        $groupedSubmissions[$submissionId]['visa'] = 'Accord';
                    } else {
                        $groupedSubmissions[$submissionId]['visa'] = 'Partiel';
                    }
                }
            }

            // Format final avec les champs spécifiques à chaque formulaire
            $finalSubmissions = [];
            foreach ($groupedSubmissions as $submissionId => $submission) {
                $formulaireId = $submission['formulaire']['id'];
                $entry = [
                    'submission_id' => $submission['submission_id'],
                    'created_at' => $submission['created_at'],
                    'formulaire' => $submission['formulaire'],
                    'soumissionnaire' => $submission['soumissionnaire'],
                    'responses' => [],
                    'avis' => $submission['avis'],
                    'decisions' => $submission['decisions'],
                    'visa' => $submission['visa']
                ];

                // Ajouter uniquement les champs du formulaire correspondant
                $fields = $formulaireFields[$formulaireId] ?? [];
                foreach ($fields as $nomChamp => $champInfo) {
                    $entry['responses'][] = [
                        'label' => $champInfo['label'],
                        'valeur' => $submission['responses'][$nomChamp]['valeur'] ?? null,
                        'type' => $champInfo['type'],
                        'idChamp' => $champInfo['idChamp'],
                    ];
                }

                $finalSubmissions[] = $entry;
            }

            $this->logger->info('Fin de listUserSubmissions', [
                'userId' => $userId,
                'type' => $submissionType,
                'submissions_count' => count($finalSubmissions)
            ]);

            return $this->json([
                'submissions' => array_values($finalSubmissions),
                'total_items' => $totalItems,
                'current_page' => $page,
                'total_pages' => $totalPages
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            $this->logger->error('Erreur dans listUserSubmissions', [
                'userId' => $userId,
                'type' => $submissionType,
                'exception' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return $this->json([
                'error' => 'Erreur interne du serveur',
                'exception' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/forms/submissions/{submissionId}', name: 'submission_details', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/submissions/{submissionId}',
        summary: 'Récupérer les détails d\'une soumission par submissionId',
        description: 'Récupère les détails d\'une soumission, incluant le formulaire associé, les avis, les décisions, un résumé du statut des décisions (visa), les informations du soumissionnaire et les valeurs soumises.',
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'submissionId',
                in: 'path',
                required: true,
                description: 'UUID de la soumission',
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Détails de la soumission récupérés avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'submission_id', type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000'),
                        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                        new OA\Property(
                            property: 'formulaire',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Formulaire de test'),
                                new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Description du formulaire'),
                                new OA\Property(property: 'categorie', type: 'string', nullable: true, example: 'Test'),
                                new OA\Property(
                                    property: 'projet',
                                    type: 'object',
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'Projet X')
                                    ]
                                )
                            ]
                        ),
                        new OA\Property(
                            property: 'soumissionnaire',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', nullable: true, example: 1),
                                new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Jean Dupont')
                            ]
                        ),
                        new OA\Property(
                            property: 'responses',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'label', type: 'string', example: 'Nom'),
                                    new OA\Property(property: 'valeur', type: 'string', nullable: true, example: 'Jean Dupont')
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'avis',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'Dupont Jean'),
                                    new OA\Property(property: 'status', type: 'string', example: 'Favorable'),
                                    new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'OK'),
                                    new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-06-23T17:46:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'decisions',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 2),
                                    new OA\Property(property: 'name', type: 'string', example: 'Martin Paul'),
                                    new OA\Property(property: 'status', type: 'string', example: 'En Attente'),
                                    new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'Validé'),
                                    new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-06-23T17:46:32+00:00')
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'visa',
                            type: 'string',
                            enum: ['Accord', 'Refus', 'Partiel', 'En Attente', 'Aucun'],
                            example: 'En Attente'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Soumission non trouvée',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Soumission non trouvée')
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Accès refusé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Accès refusé')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Non autorisé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Non autorisé')
                    ]
                )
            )
        ]
    )]
    public function getSubmissionDetails(string $submissionId): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $currentUser = $this->getUser();

        if (!$currentUser || !method_exists($currentUser, 'getId')) {
            $this->logger->warning('Utilisateur non authentifié ou invalide', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Non autorisé'], Response::HTTP_UNAUTHORIZED);
        }

        $this->logger->debug('Début de getSubmissionDetails', [
            'submissionId' => $submissionId,
            'userId' => $currentUser->getId()
        ]);

        $valeurs = $this->valeurChampRepository->createQueryBuilder('vf')
            ->where('vf.submissionId = :submissionId')
            ->andWhere('vf.isDelete = :isDelete')
            ->setParameter('submissionId', $submissionId)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();

        if (empty($valeurs)) {
            $this->logger->warning('Soumission non trouvée', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Soumission non trouvée'], Response::HTTP_NOT_FOUND);
        }

        $formulaire = $valeurs[0]->getFormulaire();
        if (!$formulaire) {
            $this->logger->warning('Formulaire manquant pour la soumission', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Formulaire non trouvé'], Response::HTTP_NOT_FOUND);
        }

        $soumissionnaire = $valeurs[0]->getSoumissionnaire();
        $soumissionnaireId = $soumissionnaire ? $soumissionnaire->getId() : null;
        $currentUserId = $currentUser->getId();

        $approbateursRaw = $formulaire->getApprobateurs();
        $validateursRaw = $formulaire->getValidateurs();

        if (is_array($approbateursRaw)) {
            $approbateursIds = array_filter($approbateursRaw, 'is_int');
        } elseif (is_string($approbateursRaw)) {
            try {
                $approbateursIds = json_decode($approbateursRaw, true) ?: [];
                $approbateursIds = array_filter((array)$approbateursIds, 'is_int');
            } catch (\JsonException $e) {
                $this->logger->warning('JSON invalide pour approbateurs', [
                    'submissionId' => $submissionId,
                    'formulaireId' => $formulaire->getId(),
                    'approbateurs' => substr($approbateursRaw, 0, 100),
                    'exception' => $e->getMessage()
                ]);
                $approbateursIds = [];
            }
        } else {
            $approbateursIds = [];
        }

        if (is_array($validateursRaw)) {
            $validateursIds = array_filter($validateursRaw, 'is_int');
        } else {
            try {
                $validateursIds = json_decode($validateursRaw, true) ?: [];
                $validateursIds = array_filter((array)$validateursIds, 'is_int');
            } catch (\JsonException $e) {
                $this->logger->warning('JSON invalide pour validateurs', [
                    'submissionId' => $submissionId,
                    'formulaireId' => $formulaire->getId(),
                    'validateurs' => substr($validateursRaw, 0, 100),
                    'exception' => $e->getMessage()
                ]);
                $validateursIds = [];
            }
        }

        // Ajouter les approbateurs supplémentaires depuis ValeurChamp.approbateursExtra
        foreach ($valeurs as $valeur) {
            $extra = $valeur->getApprobateursExtra() ?? [];
            if (isset($extra['posteSup']) && is_numeric($extra['posteSup'])) {
                $approbateursIds[] = (int)$extra['posteSup'];
            }
            if (isset($extra['chefDepartement']) && is_numeric($extra['chefDepartement'])) {
                $approbateursIds[] = (int)$extra['chefDepartement'];
            }
        }
        $approbateursIds = array_unique($approbateursIds);

        // Vérification d'accès
        // if ($soumissionnaireId !== $currentUserId && !in_array($currentUserId, $approbateursIds) && !in_array($currentUserId, $validateursIds)) {
        //     $this->logger->warning('Accès non autorisé à la soumission', [
        //         'submissionId' => $submissionId,
        //         'userId' => $currentUserId
        //     ]);
        //     return $this->json(['error' => 'Accès refusé'], Response::HTTP_FORBIDDEN);
        // }

        try {
           $approbateurs = $this->listeFormsRepository->getApprobateurs($formulaire);
            $validateurs = $this->listeFormsRepository->getValidateurs($formulaire);

            // Récupérer les IDs des approbateurs standards
            $approbateursIdsStandards = array_map(function($user) {
                return $user->getId();
            }, $approbateurs);

            // Récupérer les IDs des approbateurs extra
            $approbateursExtraIds = [];
            foreach ($valeurs as $valeur) {
                $extra = $valeur->getApprobateursExtra() ?? [];
                if (isset($extra['posteSup']) && is_numeric($extra['posteSup'])) {
                    $approbateursExtraIds[] = (int)$extra['posteSup'];
                }
                if (isset($extra['chefDepartement']) && is_numeric($extra['chefDepartement'])) {
                    $approbateursExtraIds[] = (int)$extra['chefDepartement'];
                }
            }

            // Fusionner avec les extra en premier
            $approbateursIds = array_unique(array_merge($approbateursExtraIds, $approbateursIdsStandards));

            // Reconstituer les objets User
            $approbateurs = array_map(function($id) {
                return $this->userRepository->find($id);
            }, $approbateursIds);

            // Supprimer les null (au cas où un ID n'existe pas)
            $approbateurs = array_filter($approbateurs);

        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de la récupération des approbateurs/validateurs', [
                'submissionId' => $submissionId,
                'formulaireId' => $formulaire->getId(),
                'exception' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return $this->json(['error' => 'Erreur interne du serveur'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $submissionData = [
            'submission_id' => $submissionId,
            'created_at' => $valeurs[0]->getCreatedAt()?->format(\DateTimeInterface::ATOM),
            'formulaire' => [
                'id' => $formulaire->getId(),
                'name' => $formulaire->getNom(),
                'description' => $formulaire->getDescription(),
                'categorie' => $formulaire->getCategorie(),
                'projet' => $formulaire->getProjet() ? [
                    'id' => $formulaire->getProjet()->getId(),
                    'name' => $formulaire->getProjet()->getName()
                ] : null
            ],
            'soumissionnaire' => $soumissionnaire ? [
                'id' => $soumissionnaire->getId(),
                'name' => ($soumissionnaire -> getLastName() ?? ''),
                'poste' => $soumissionnaire -> getUserRoles() -> first() ? ($soumissionnaire -> getUserRoles() -> first() -> getRole() -> getName() ?? null) : null,
                'departement' => $soumissionnaire -> getUserRoles() -> first() && $soumissionnaire -> getUserRoles() -> first() -> getRole() -> getIdDepartement() ? ($soumissionnaire -> getUserRoles() -> first() -> getRole() -> getIdDepartement() -> getNameDepartement() ?? null) : null
                // 'departement' => ($soumissionnaire -> getUserRoles() -> getRole() -> getIdDepartement() -> getNameDepartement() ?? ''),
            ] : ['id' => null, 'name' => null],
            'responses' => [],
            'avis' => array_map(function ($user) {
                return [
                    'id' => $user->getId(),
                    'name' => ($user->getLastName() ?? ''),
                    'status' => 'En Attente',
                    'commentaire' => null,
                    'date' => null
                ];
            }, $approbateurs),
            'decisions' => array_map(function ($user) {
                return [
                    'id' => $user->getId(),
                    'name' => ($user->getLastName() ?? ''),
                    'status' => 'En Attente',
                    'commentaire' => null,
                    'date' => null
                ];
            }, $validateurs),
            'visa' => 'Aucun'
        ];

        $allFieldNames = [];
        foreach ($valeurs as $valeur) {
            try {
                $champ = $valeur->getChampFormulaire();
                $nomChamp = $champ ? ($champ->getName() ?? 'Champ inconnu') : 'Champ inconnu';
                $labelChamp = $champ ? ($champ->getLabel() ?? 'Champ inconnu') : 'Champ inconnu';
                $fieldType = $champ ? ($champ->getType() ?? 'text') : 'text';
                $idChamp = $champ ? ($champ->getId() ?? 'Champ inconnu') : 'Champ inconnu';
                $allFieldNames[$nomChamp] = [
                    'label' => $labelChamp,
                    'type' => $fieldType,
                    'idChamp' => $idChamp
                ];
                $val = $valeur->getValeur();

                if (!is_scalar($val) && $val !== null) {
                    try {
                        $val = json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                        $this->logger->debug('Conversion de valeur non scalaire en JSON', [
                            'submissionId' => $submissionId,
                            'champ_formulaire_id' => $champ?->getId(),
                            'valeur' => substr($val, 0, 100)
                        ]);
                    } catch (\JsonException $e) {
                        $this->logger->warning('Échec de la conversion JSON', [
                            'submissionId' => $submissionId,
                            'valeur' => substr((string) $val, 0, 100),
                            'exception' => $e->getMessage()
                        ]);
                        $val = '';
                    }
                }
                $val = (string) ($val ?? '');

                if ($champ && in_array($champ->getType(), ['relation', 'relation_multiple'])) {
                    $relatedTo = $champ -> getRelatedTo();
                    $repo = match($relatedTo) {
                        'Departement' => $this -> departementRepository,
                            'Projet' => $this -> projetRepository,
                                'Personnel' => $this -> userRepository,
                        default => null
                    };

                    if ($repo && $val) {
                        $ids = array_filter(explode(';', $val), 'is_numeric');
                        $val = array_filter(array_map(function ($id) use($repo, $relatedTo) {
                            $item = $repo -> find((int) $id);
                            if(!$item) {
                                return null;
                            }
                            $name = match($relatedTo) {
                            'Departement' => $item -> getNameDepartement() ?? '',
                            'Projet' => $item -> getName() ?? '',
                            'Personnel' => ($item -> getLastName() ?? ''). ' ' . ($item -> getFirstName() ?? ''),
                            default => ''
                        };
                        if ($name === '') {
                            return null;
                        }
                        return [
                            'id' => (int) $id,
                            'name' => $name
                        ];
                    }, $ids));
                } else {
                    $val = [];
                }
                }

                if ($champ && in_array($champ->getType(), ['select_multiple'])) {
                    $val = implode(';', array_filter(explode(';', $val)));
                }

                $submissionData['responses'][$nomChamp] = [
                    'label' => $labelChamp,
                    'valeur' => $val,
                    'type' => $fieldType,
                    'idChamp' => $idChamp,
                ];

                $existingAvis = $valeur->getAvis() ?? [];
                foreach ($existingAvis as $avisEntry) {
                    $personnelId = $avisEntry['personnel'];
                    $avisType = $avisEntry['type'] ?? 'Avis';
                    if ($avisType === 'Avis') {
                        foreach ($submissionData['avis'] as &$avis) {
                            if ($avis['id'] == $personnelId) {
                                $avis['status'] = $avisEntry['avis'];
                                $avis['commentaire'] = $avisEntry['commentaire'] ?? null;
                                $avis['date'] = $avisEntry['date'] ?? null;
                                break;
                            }
                        }
                    } elseif ($avisType === 'Decision') {
                        foreach ($submissionData['decisions'] as &$decision) {
                            if ($decision['id'] == $personnelId) {
                                $decision['status'] = $avisEntry['avis'];
                                $decision['commentaire'] = $avisEntry['commentaire'] ?? null;
                                $decision['date'] = $avisEntry['date'] ?? null;
                                break;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->logger->warning('Erreur lors du traitement de la valeur dans getSubmissionDetails', [
                    'submissionId' => $submissionId,
                    'champ_formulaire_id' => $valeur->getChampFormulaire()?->getId(),
                    'valeur' => substr((string) $valeur->getValeur(), 0, 100),
                    'exception' => $e->getMessage(),
                    'trace' => substr($e->getTraceAsString(), 0, 500)
                ]);
                continue;
            }
        }

        // Récupérer tous les champs du formulaire pour inclure ceux sans réponse
        $allChamps = $this->valeurChampRepository->createQueryBuilder('vf')
            ->select('cf.name, cf.label, cf.type')
            ->leftJoin('vf.champFormulaire', 'cf')
            ->leftJoin('vf.formulaire', 'f')
            ->where('f.id = :formulaire')
            ->andWhere('vf.submissionId = :submissionId')
            ->setParameter('formulaire', $formulaire->getId())
            ->setParameter('submissionId', $submissionId)
            ->groupBy('cf.id')
            ->getQuery()
            ->getResult();

        foreach ($allChamps as $champ) {
            $allFieldNames[$champ['name']] = [
                'label' => $champ['label'] ?? 'Champ inconnu',
                'type' => $champ['type'] ?? 'text',
                'idChamp' => $champ['id'] ?? 'text'
            ];
        }

        // Format final des réponses avec tous les champs
        $finalResponses = [];
        foreach ($allFieldNames as $nomChamp => $champInfo) {
            $finalResponses[] = [
                'label' => $champInfo['label'],
                'valeur' => $submissionData['responses'][$nomChamp]['valeur'] ?? null,
                'type' => $champInfo['type'],
                'idChamp' => $champInfo['idChamp'],
            ];
        }
        $submissionData['responses'] = $finalResponses;

        // Calculer le statut visa
        $decisions = $submissionData['decisions'];
        if (empty($decisions)) {
            $submissionData['visa'] = 'Aucun';
        } elseif (in_array('En Attente', array_column($decisions, 'status'))) {
            $submissionData['visa'] = 'En Attente';
        } else {
            $statuses = array_column($decisions, 'status');
            if (in_array('Refus', $statuses) || in_array('Défavorable', $statuses) || in_array('Rejet', $statuses)) {
                $submissionData['visa'] = 'Refus';
            } elseif (count(array_unique($statuses)) === 1 && in_array($statuses[0], ['Accord', 'Favorable'])) {
                $submissionData['visa'] = 'Accord';
            } else {
                $submissionData['visa'] = 'Partiel';
            }
        }

        $this->logger->info('Fin de getSubmissionDetails', [
            'submissionId' => $submissionId,
            'userId' => $currentUser->getId()
        ]);

        return $this->json($submissionData, Response::HTTP_OK, [], ['json_encode_options' => JSON_THROW_ON_ERROR]);
    }

    #[Route('/forms/submissions/{submissionId}/avis', name: 'submission_update_avis', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/forms/submissions/{submissionId}/avis',
        summary: 'Ajouter ou mettre à jour un avis ou une décision pour une soumission',
        description: 'Permet d\'ajouter un nouvel avis ou une décision, ou de mettre à jour un existant, pour une soumission. L\'ID du personnel, le type (Avis ou Decision), et l\'avis/décision sont requis.',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'submissionId',
                in: 'path',
                required: true,
                description: 'UUID de la soumission',
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'personnel',
                        type: 'integer',
                        description: 'ID du personnel donnant l\'avis ou la décision',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'type',
                        type: 'string',
                        enum: ['Avis', 'Decision'],
                        description: 'Type de l\'entrée (Avis ou Decision)',
                        example: 'Avis'
                    ),
                    new OA\Property(
                        property: 'avis',
                        type: 'string',
                        description: 'Valeur de l\'avis (Favorable/Défavorable pour Avis, Accord/Rejet pour Decision)',
                        example: 'Favorable'
                    ),
                    new OA\Property(
                        property: 'commentaire',
                        type: 'string',
                        nullable: true,
                        description: 'Commentaire facultatif associé',
                        example: 'Tout est en ordre'
                    )
                ],
                required: ['personnel', 'type', 'avis']
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Avis ou décision ajouté(e) ou mis(e) à jour avec succès',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Avis ou décision mis à jour avec succès'),
                        new OA\Property(property: 'submission_id', type: 'string', example: '123e4567-e89b-12d3-a456-426614174000'),
                        new OA\Property(
                            property: 'avis',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'personnel', type: 'string', example: '1'),
                                    new OA\Property(property: 'type', type: 'string', example: 'Avis'),
                                    new OA\Property(property: 'avis', type: 'string', example: 'Favorable'),
                                    new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'Tout est en ordre'),
                                    new OA\Property(property: 'date', type: 'string', format: 'date-time', example: '2025-06-23T17:46:32+00:00')
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Requête invalide',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Type doit être "Avis" ou "Decision"')
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Accès refusé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Le personnel n\'est pas autorisé à donner un avis')
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Soumission non trouvée',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Soumission non trouvée')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Non autorisé',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Non autorisé')
                    ]
                )
            )
        ]
    )]
    public function updateAvis(string $submissionId, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $this->logger->debug('Début de updateAvis', ['submissionId' => $submissionId]);

        // Récupérer les données de la requête
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->logger->warning('JSON invalide dans la requête', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Requête JSON invalide'], Response::HTTP_BAD_REQUEST);
        }

        $personnelId = $data['personnel'] ?? null;
        $type = $data['type'] ?? null;
        $avis = $data['avis'] ?? null;
        $commentaire = $data['commentaire'] ?? null;

        // Validation des champs requis
        if (!$personnelId || !is_numeric($personnelId)) {
            $this->logger->warning('personnel manquant ou invalide', ['personnel' => $personnelId]);
            return $this->json(['error' => 'personnel est requis et doit être un nombre'], Response::HTTP_BAD_REQUEST);
        }

        if (!in_array($type, ['Avis', 'Decision'])) {
            $this->logger->warning('Type invalide', ['type' => $type]);
            return $this->json(['error' => 'Type doit être "Avis" ou "Decision"'], Response::HTTP_BAD_REQUEST);
        }

        // Validation de l'avis selon le type
        $validAvis = $type === 'Avis' ? ['Favorable', 'Défavorable'] : ['Accord', 'Rejet'];
        if (!in_array($avis, $validAvis)) {
            $this->logger->warning('Avis invalide pour le type', ['avis' => $avis, 'type' => $type]);
            return $this->json(['error' => sprintf('L\'avis doit être l\'un des suivants pour %s : %s', $type, implode(', ', $validAvis))], Response::HTTP_BAD_REQUEST);
        }

        // Récupérer les valeurs de la soumission
        $valeurs = $this->valeurChampRepository->createQueryBuilder('vf')
            ->where('vf.submissionId = :submissionId')
            ->andWhere('vf.isDelete = :isDelete')
            ->setParameter('submissionId', $submissionId)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();

        if (empty($valeurs)) {
            $this->logger->warning('Soumission non trouvée', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Soumission non trouvée'], Response::HTTP_NOT_FOUND);
        }

        $formulaire = $valeurs[0]->getFormulaire();
        if (!$formulaire) {
            $this->logger->warning('Formulaire manquant pour la soumission', ['submissionId' => $submissionId]);
            return $this->json(['error' => 'Formulaire non trouvé'], Response::HTTP_NOT_FOUND);
        }

        // Vérifier si le personnel est approbateur ou validateur
        $approbateursRaw = $formulaire->getApprobateurs();
        $validateursRaw = $formulaire->getValidateurs();

        if (is_array($approbateursRaw)) {
            $approbateursIds = array_filter($approbateursRaw, 'is_int');
        } elseif (is_string($approbateursRaw)) {
            try {
                $approbateursIds = json_decode($approbateursRaw, true) ?: [];
                $approbateursIds = array_filter((array)$approbateursIds, 'is_int');
            } catch (\JsonException $e) {
                $this->logger->warning('JSON invalide pour approbateurs', [
                    'submissionId' => $submissionId,
                    'formulaireId' => $formulaire->getId(),
                    'approbateurs' => substr($approbateursRaw, 0, 100)
                ]);
                $approbateursIds = [];
            }
        } else {
            $approbateursIds = [];
        }

        if (is_array($validateursRaw)) {
            $validateursIds = array_filter($validateursRaw, 'is_int');
        } elseif (is_string($validateursRaw)) {
            try {
                $validateursIds = json_decode($validateursRaw, true) ?: [];
                $validateursIds = array_filter((array)$validateursIds, 'is_int');
            } catch (\JsonException $e) {
                $this->logger->warning('JSON invalide pour validateurs', [
                    'submissionId' => $submissionId,
                    'formulaireId' => $formulaire->getId(),
                    'validateurs' => substr($validateursRaw, 0, 100)
                ]);
                $validateursIds = [];
            }
        } else {
            $validateursIds = [];
        }

        // Ajouter les approbateurs supplémentaires depuis ValeurChamp.approbateursExtra
        foreach ($valeurs as $valeur) {
            $extra = $valeur->getApprobateursExtra() ?? [];
            if (isset($extra['posteSup']) && is_numeric($extra['posteSup'])) {
                $approbateursIds[] = (int)$extra['posteSup'];
            }
            if (isset($extra['chefDepartement']) && is_numeric($extra['chefDepartement'])) {
                $approbateursIds[] = (int)$extra['chefDepartement'];
            }
        }
        $approbateursIds = array_unique($approbateursIds);

        // Vérifier l'autorisation selon le type
        if ($type === 'Avis' && !in_array((int)$personnelId, $approbateursIds)) {
            $this->logger->warning('Personnel non autorisé à donner un avis', [
                'submissionId' => $submissionId,
                'personnelId' => $personnelId
            ]);
            return $this->json(['error' => 'Le personnel n\'est pas autorisé à donner un avis'], Response::HTTP_FORBIDDEN);
        }
        if ($type === 'Decision' && !in_array((int)$personnelId, $validateursIds)) {
            $this->logger->warning('Personnel non autorisé à donner une décision', [
                'submissionId' => $submissionId,
                'personnelId' => $personnelId
            ]);
            return $this->json(['error' => 'Le personnel n\'est pas autorisé à donner une décision'], Response::HTTP_FORBIDDEN);
        }

        // Mettre à jour ou ajouter l'avis pour chaque ValeurChamp
        foreach ($valeurs as $valeur) {
            $existingAvis = $valeur->getAvis() ?? [];
            $updatedAvis = [];

            // Vérifier si un avis existe déjà pour ce personnel
            $avisExists = false;
            foreach ($existingAvis as $avisEntry) {
                if ($avisEntry['personnel'] == (string)$personnelId && ($avisEntry['type'] ?? 'Avis') == $type) {
                    // Mise à jour de l'entrée existante
                    $updatedAvis[] = [
                        'personnel' => (string)$personnelId,
                        'type' => $type,
                        'avis' => $avis,
                        'commentaire' => $commentaire,
                        'date' => (new \DateTime())->format(\DateTimeInterface::ATOM)
                    ];
                    $avisExists = true;
                } else {
                    $updatedAvis[] = $avisEntry;
                }
            }

            // Si aucun avis existant pour ce personnel et type, ajouter une nouvelle entrée
            if (!$avisExists) {
                $updatedAvis[] = [
                    'personnel' => (string)$personnelId,
                    'type' => $type,
                    'avis' => $avis,
                    'commentaire' => $commentaire,
                    'date' => (new \DateTime())->format(\DateTimeInterface::ATOM)
                ];
            }

            try {
                $valeur->setAvis($updatedAvis);
                $this->entityManager->persist($valeur);
            } catch (\InvalidArgumentException $e) {
                $this->logger->warning('Erreur de validation des avis', [
                    'submissionId' => $submissionId,
                    'valeurId' => $valeur->getId(),
                    'exception' => $e->getMessage()
                ]);
                return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
            }
        }

        try {
            $this->entityManager->flush();
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de l\'enregistrement des avis', [
                'submissionId' => $submissionId,
                'exception' => $e->getMessage()
            ]);
            return $this->json(['error' => 'Erreur lors de l\'enregistrement des avis'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $this->logger->info('Avis ou décision mis à jour avec succès', [
            'submissionId' => $submissionId,
            'personnelId' => $personnelId,
            'type' => $type,
            'avis' => $avis
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Avis ou décision mis à jour avec succès',
            'submission_id' => $submissionId,
            'avis' => $valeurs[0]->getAvis()
        ], Response::HTTP_OK);
    }
}