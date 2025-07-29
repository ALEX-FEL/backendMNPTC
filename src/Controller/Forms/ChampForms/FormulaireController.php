<?php

namespace App\Controller\Forms\ChampForms;

use App\Entity\Forms\ListeForms;
use App\Entity\Forms\ChampForms;
use App\Entity\Forms\ValeurChamp;
use App\Repository\Core\DepartementRepository as CoreDepartementRepository;
use App\Repository\Core\RoleRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\UserRoleRepository;
use App\Repository\Forms\ChampFormsRepository;
use App\Repository\Forms\ListeFormsRepository;
use App\Repository\Projet\ProjetRepository;
use App\Service\Core\FileService;
use App\Service\Projet\TaskCreationService;
use OpenApi\Attributes as OA;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Security\Core\Security;

#[OA\Tag(name: "Formulaire")]
class FormulaireController extends AbstractController
{
    public function __construct(
        private CoreDepartementRepository $departementRepository,
        private ProjetRepository $projetRepository,
        private UserRepository $userRepository,
        private FileService $fileService,
        private ListeFormsRepository $listeFormsRepository, 
        private TaskCreationService $taskCreationService,
        private UserRoleRepository $userRoleRepository,
        private RoleRepository $roleRepository
    ) {}

    #[Route('/forms/forms/{id}', name: 'api_form_show', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/forms/{id}',
        summary: 'Retrieves a ListeForms resource.',
        description: "Retrieves a ListeForms resource with its fields (without values).",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du formulaire',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Formulaire Exemple'),
                        new OA\Property(
                            property: 'champs',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'champ_1'),
                                    new OA\Property(property: 'label', type: 'string', example: 'Champ 1'),
                                    new OA\Property(property: 'type', type: 'string', example: 'text'),
                                    new OA\Property(property: 'isObligatoire', type: 'boolean', example: false),
                                    new OA\Property(
                                        property: 'options',
                                        type: 'array',
                                        items: new OA\Items(type: 'string'),
                                        example: ["Option 1", "Option 2"]
                                    )
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function show(ListeForms $formulaire): JsonResponse
    {
        $data = [
            'Departement' => $this->departementRepository->findAllDepartement(),
            'Projet' => $this->projetRepository->findAllProjet(),
            'Personnel' => $this->userRepository->finduserByType(42)
        ];

        $champs = $formulaire->getChampForms()->map(function ($champ) use ($data) {
            $options = $champ->getOptions();
            if (in_array($champ->getType(), ['select', 'select_multiple', 'relation', 'relation_multiple'])) {
                if (in_array($champ->getType(), ['relation', 'relation_multiple'])) {
                    $relatedTo = $champ->getRelatedTo();
                    if ($relatedTo && isset($data[$relatedTo])) {
                        $options = array_map(function ($item) use ($relatedTo) {
                            return [
                                'id' => (string) $item['id'],
                                'name' => $relatedTo === 'Departement' ? ($item['nameDepartement'] ?? $item['libelleDepartement'] ?? 'N/A') :
                                        ($relatedTo === 'Personnel' ? ($item['lastName'] ?? 'N/A') : ($item['name'] ?? 'N/A'))
                            ];
                        }, $data[$relatedTo]);
                    }
                } elseif (in_array($champ->getType(), ['select', 'select_multiple'])) {
                    // Formatter les options de select/select_multiple comme [{id, name}]
                    $options = array_map(function ($option) {
                        return [
                            'id' => (string) $option,
                            'name' => (string) $option
                        ];
                    }, is_array($options) ? $options : []);
                }
            }

            return [
                'id' => $champ->getId(),
                'name' => $champ->getName(),
                'label' => $champ->getLabel(),
                'type' => $champ->getType(),
                'isObligatoire' => $champ->isObligatoire(),
                'options' => $options,
            ];
        });

        return $this->json([
            'id' => $formulaire->getId(),
            'name' => $formulaire->getNom(),
            'champs' => $champs,
        ]);
    }

    #[Route('/forms/forms', name: 'api_form_list', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/forms',
        summary: 'Retrieves all ListeForms resources.',
        description: 'Retrieves a list of all ListeForms resources with their fields (without values).',
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'name', type: 'string', example: 'Formulaire Exemple'),
                            new OA\Property(
                                property: 'champs',
                                type: 'array',
                                items: new OA\Items(
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'champ_1'),
                                        new OA\Property(property: 'label', type: 'string', example: 'Champ 1'),
                                        new OA\Property(property: 'type', type: 'string', example: 'text'),
                                        new OA\Property(property: 'isObligatoire', type: 'boolean', example: false),
                                        new OA\Property(
                                            property: 'options',
                                            type: 'array',
                                            items: new OA\Items(
                                                type: 'object',
                                                properties: [
                                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                                    new OA\Property(property: 'name', type: 'string', example: 'Option 1')
                                                ]
                                            )
                                        )
                                    ]
                                )
                            )
                        ]
                    )
                )
            ),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function list(): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // Récupérer uniquement les formulaires non supprimés
        $formulaires = $this->listeFormsRepository->createQueryBuilder('lf')
            ->where('lf.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();
    
        // Récupérer tous les formulaires
        // $formulaires = $this->listeFormsRepository->findAll();

        // Données pour les champs relationnels
        $data = [
            'Departement' => $this->departementRepository->findAllDepartement(), // Déjà un tableau [{id, nameDepartement, libelleDepartement}]
            'Projet' => array_map(function ($projet) {
                return [
                    'id' => $projet->getId(),
                    'name' => $projet->getName() ?? $projet->getName() ?? 'N/A' // Ajuste selon la propriété réelle
                ];
            }, $this->projetRepository->findAllProjet()),
            'Personnel' => $this->userRepository->finduserByType(42) // Déjà un tableau [{id, lastName}]
        ];

        // Mapper les formulaires
        $formulairesData = array_map(function ($formulaire) use ($data) {
            // Filtrer les champs non supprimés
            $champs = $formulaire->getChampForms()->filter(function ($champ) {
                return $champ->isDelete() === false; // Supposant que la méthode isDelete() existe
            })->map(function ($champ) use ($data) {
                $options = $champ->getOptions() ?? [];
                // Formatter les options pour select, select_multiple, relation, relation_multiple
                if (in_array($champ->getType(), ['select', 'select_multiple', 'relation', 'relation_multiple'])) {
                    if (in_array($champ->getType(), ['relation', 'relation_multiple'])) {
                        $relatedTo = $champ->getRelatedTo();
                        if ($relatedTo && isset($data[$relatedTo])) {
                            $options = array_map(function ($item) use ($relatedTo) {
                                return [
                                    'id' => (string) $item['id'],
                                    'name' => $relatedTo === 'Departement' ? ($item['nameDepartement'] ?? $item['libelleDepartement'] ?? 'N/A') :
                                            ($relatedTo === 'Personnel' ? ($item['lastName'] ?? 'N/A') : ($item['name'] ?? 'N/A'))
                                ];
                            }, $data[$relatedTo]);
                        }
                    } elseif (in_array($champ->getType(), ['select', 'select_multiple'])) {
                        // Formatter les options de select/select_multiple comme [{id, name}]
                        $options = array_map(function ($option) {
                            return [
                                'id' => (string) $option,
                                'name' => (string) $option
                            ];
                        }, is_array($options) ? $options : []);
                    }
                }

                return [
                    'id' => $champ->getId(),
                    'name' => $champ->getName(),
                    'label' => $champ->getLabel(),
                    'type' => $champ->getType(),
                    'isObligatoire' => $champ->isObligatoire(),
                    'options' => $options,
                ];
            })->toArray();

            return [
                'id' => $formulaire->getId(),
                'name' => $formulaire->getNom(),
                'champs' => $champs,
            ];
        }, $formulaires);

        // Logger les données avant sérialisation pour débogage
        error_log('Données avant sérialisation: ' . print_r($formulairesData, true));

        return $this->json($formulairesData);
    }


    #[Route('/forms/forms/{id}/submit', name: 'api_form_submit', methods: ['POST'])]
    #[OA\Post(
        path: '/forms/forms/{id}/submit',
        summary: 'Submits values for a form.',
        description: "Submits values for a form (including files). Files must be referenced in 'valeurs.valeur' as 'file_<champ_id>' and sent in multipart.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du formulaire',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "valeurs",
                            type: "string",
                            description: <<<EOD
                                Chaîne JSON contenant un tableau d'objets ayant la forme :
                                [
                                {"champ_id": 1, "valeur": "texte ou valeur"},
                                {"champ_id": 2, "valeur": 123},
                                {"champ_id": 3, "valeur": "file_3"} // si fichier lié à ce champ
                                ]
                                Pour les fichiers, utilisez "valeur": "file_<id>" et ajoutez un champ `file_<id>` contenant le fichier dans le même POST multipart.
                                EOD
                        ),
                        new OA\Property(
                            property: "submission_id",
                            type: "string",
                            nullable: true,
                            description: "UUID facultatif pour lier une soumission existante"
                        ),
                        new OA\Property(
                            property: "file_3",
                            type: "string",
                            format: "binary",
                            nullable: true,
                            description: "Fichier associé au champ dont la valeur est 'file_3'"
                        )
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
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'submission_id', type: 'string', example: '123e4567-e89b-12d3-a456-426614174000')
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Error 400: Bad Request.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'valeurs doit être un tableau JSON')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function submit(
        Request $request,
        ListeForms $formulaire,
        EntityManagerInterface $em,
        ChampFormsRepository $champRepo
    ): JsonResponse {
        $data = $request->request->all();
        $files = $request->files->all();

        // Générer un nouvel UUID si aucun submission_id n'est fourni
        $submissionId = isset($data['submission_id']) && !empty($data['submission_id']) 
            ? $data['submission_id'] 
            : Uuid::v4()->toRfc4122();

        $valeursJson = $data['valeurs'] ?? '[]';
        $valeurs = json_decode($valeursJson, true);

        if (!is_array($valeurs)) {
            return $this->json(['error' => 'valeurs doit être un tableau JSON'], 400);
        }

        // Récupérer l'utilisateur connecté (soumissionnaire)
        $soumissionnaire = $this->getUser();
        if (!$soumissionnaire) {
            return $this->json(['error' => 'Non autorisé'], Response::HTTP_UNAUTHORIZED);
        }

        // Récupérer le département via le rôle du soumissionnaire
        $departementId = null;
        $isChefDepartement = false;
        $userRole = $this->userRoleRepository->findOneBy(
            ['user' => $soumissionnaire],
            ['createdAt' => 'DESC']
        );
        if ($userRole && $userRole->getRole()) {
            $departementId = $userRole->getRole()->getIdDepartement();
            if ($userRole->getRole()->getStatut() === 'Chef de Département') {
                $isChefDepartement = true;
            }
        }

        // Récupérer le poste supérieur
        $posteSupUser = null;
        if ($userRole && $userRole->getRole() && $userRole->getRole()->getPosteSup()) {
            $posteSupRole = $userRole->getRole()->getPosteSup();
            $posteSupUserRole = $this->userRoleRepository->findOneBy(['role' => $posteSupRole]);
            $posteSupUser = $posteSupUserRole ? $posteSupUserRole->getUser() : null;
        }

        // Récupérer le chef de département (si soumissionnaire n'est pas chef)
        $chefDepartementUser = null;
        if ($departementId && !$isChefDepartement) {
            $chefRole = $this->roleRepository->findOneBy([
                'statut' => 'Chef de Département',
                'IdDepartement' => $departementId,
                'isDelete' => false
            ]);
            if ($chefRole) {
                $chefUserRole = $this->userRoleRepository->findOneBy(['role' => $chefRole]);
                $chefDepartementUser = $chefUserRole ? $chefUserRole->getUser() : null;
            }
        }

        // Préparer les approbateurs supplémentaires
        $approbateursExtra = [];
        if ($posteSupUser) {
            $approbateursExtra['posteSup'] = $posteSupUser->getId();
        }
        if ($chefDepartementUser) {
            $approbateursExtra['chefDepartement'] = $chefDepartementUser->getId();
        }

        // Collecter les objets ValeurChamp
        $valeurChampsEntities = [];
        foreach ($valeurs as $entry) {
            $champId = $entry['champ_id'] ?? null;
            $valeur = $entry['valeur'] ?? null;

            $champ = $champRepo->find($champId);
            if (!$champ || $champ->getFormulaire() !== $formulaire) {
                continue;
            }

            $type = $champ->getType();

            // Gestion des fichiers
            if ($type === 'file' && is_string($valeur) && str_starts_with($valeur, 'file_')) {
                $fileKey = $valeur;
                $file = $files[$fileKey] ?? null;

                if ($file) {
                    // Supprimer ancien fichier si présent
                    $old = $em->getRepository(ValeurChamp::class)->findOneBy([
                        'formulaire' => $formulaire,
                        'champFormulaire' => $champ,
                        'submissionId' => $submissionId
                    ]);
                    if ($old && $old->getValeur()) {
                        $this->fileService->removeFile(
                            $this->getParameter('kernel.project_dir') . '/public' . $old->getValeur()
                        );
                    }

                    // Upload du fichier
                    $filePath = $this->fileService->uploadFile(
                        $this->getParameter('app_uploads_forms_core_directory'),
                        $file
                    );
                    if ($filePath) {
                        $valeur = $this->getParameter('app_uploads_forms_core') . $filePath;
                    } else {
                        $valeur = null;
                    }
                } else {
                    $valeur = null;
                }
            }

            // Gestion des select_multiple et relation_multiple
            if (in_array($type, ['select_multiple', 'relation_multiple']) && is_array($valeur)) {
                $valeur = implode(';', array_map('trim', $valeur));
            }

            // Recherche d'une valeur existante pour ce champ et submissionId
            $existing = $em->getRepository(ValeurChamp::class)->findOneBy([
                'formulaire' => $formulaire,
                'champFormulaire' => $champ,
                'submissionId' => $submissionId
            ]);

            if (!$existing) {
                $existing = new ValeurChamp();
                $existing->setFormulaire($formulaire);
                $existing->setChampFormulaire($champ);
                $existing->setSubmissionId($submissionId);
                $existing->setSoumissionnaire($soumissionnaire);
                $existing->setCreatedAt(new \DateTimeImmutable());
            }

            $existing->setValeur($valeur);
            // Ajouter approbateursExtra à chaque ValeurChamp si non vide
            if (!empty($approbateursExtra)) {
                $existing->setApprobateursExtra($approbateursExtra);
            }
            $em->persist($existing);
            $valeurChampsEntities[] = $existing; // Collecter l'objet ValeurChamp
        }

        // Créer des tâches pour les approbateurs et validateurs
        $this->taskCreationService->createTasksForFormSubmission(
            $formulaire,
            $submissionId,
            new \DateTimeImmutable(),
            $soumissionnaire,
            $valeurChampsEntities,
            array_filter([
                $posteSupUser?->getId(),
                $chefDepartementUser?->getId(),
            ])
        );

        $em->flush();

        return $this->json(['success' => true, 'submission_id' => $submissionId]);
    }


    #[Route('/forms/forms/{id}/responses', name: 'api_form_responses', methods: ['GET'])]
    #[OA\Get(
        path: '/forms/forms/{id}/responses',
        summary: 'Récupère les valeurs soumises pour un formulaire',
        description: 'Récupère toutes les valeurs soumises pour un formulaire, groupées par soumission, avec les avis, décisions, un résumé du statut des décisions (visa) et les informations du soumissionnaire.',
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du formulaire',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Opération réussie',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'submission_id', type: 'string', format: 'uuid', example: '123e4567-e89b-12d3-a456-426614174000'),
                            new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-01-09T12:35:32+00:00'),
                            new OA\Property(property: 'soumissionnaire', type: 'object', properties: [
                                new OA\Property(property: 'id', type: 'integer', nullable: true, example: 1),
                                new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Jean Dupont')
                            ]),
                            new OA\Property(property: 'responses', type: 'array', items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'label', type: 'string', example: 'Nom'),
                                    new OA\Property(property: 'valeur', type: 'string', nullable: true, example: 'Jean Dupont')
                                ]
                            )),
                            new OA\Property(property: 'avis', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Dupont Jean'),
                                new OA\Property(property: 'status', type: 'string', example: 'Favorable'),
                                new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'OK')
                            ])),
                            new OA\Property(property: 'decisions', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 2),
                                new OA\Property(property: 'name', type: 'string', example: 'Martin Paul'),
                                new OA\Property(property: 'status', type: 'string', example: 'en attente'),
                                new OA\Property(property: 'commentaire', type: 'string', nullable: true, example: 'Validé')
                            ])),
                            new OA\Property(property: 'visa', type: 'object', properties: [
                                new OA\Property(property: 'status', type: 'string', enum: ['Accord', 'Refus', 'Partiel', 'en attente', 'aucun'], example: 'en attente')
                            ])
                        ]
                    )
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Formulaire non trouvé',
                content: new OA\JsonContent(type: 'object', properties: [
                    new OA\Property(property: 'error', type: 'string', example: 'Formulaire introuvable')
                ])
            ),
            new OA\Response(
                response: 401,
                description: 'Accès non autorisé',
                content: new OA\JsonContent(type: 'object', properties: [
                    new OA\Property(property: 'error', type: 'string', example: 'Accès non autorisé')
                ])
            )
        ]
    )]
    public function listResponses(int $id, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $formulaire = $em->getRepository(ListeForms::class)->find($id);
        if (!$formulaire) {
            return $this->json(['error' => 'Formulaire introuvable'], Response::HTTP_NOT_FOUND);
        }

        $valeurs = $em->getRepository(ValeurChamp::class)->findBy(
            ['formulaire' => $formulaire],
            ['createdAt' => 'ASC']
        );

        $champs = $formulaire->getChampForms();
        $allFieldNames = [];
        foreach ($champs as $champ) {
            $allFieldNames[$champ->getName()] = $champ->getLabel() ?? 'Champ inconnu';
        }

        // Regrouper par submission_id
        $grouped = [];
        foreach ($valeurs as $valeurChamp) {
            if ($valeurChamp->isDelete()) {
                continue;
            }

            $submissionId = $valeurChamp->getSubmissionId() ?? 'unknown';
            $createdAt = $valeurChamp->getCreatedAt()?->format(\DateTimeInterface::ATOM);
            $champ = $valeurChamp->getChampFormulaire();
            if (!$champ) {
                continue;
            }

            $nomChamp = $champ->getName();
            $labelChamp = $champ->getLabel() ?? 'Champ inconnu';
            $val = $valeurChamp->getValeur();
            $soumissionnaire = $valeurChamp->getSoumissionnaire();

            // Traitement des valeurs non scalaires
            if (!is_scalar($val) && $val !== null) {
                try {
                    $val = json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    $val = '';
                }
            }
            $val = (string) ($val ?? '');

            // Relations (affichage texte)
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
                    $val = array_map(function ($id) use ($repo, $relatedTo) {
                        $item = $repo->find((int) $id);
                        if (!$item) {
                            return '';
                        }
                        return match ($relatedTo) {
                            'Departement' => $item->getNameDepartement() ?? '',
                            'Projet' => $item->getName() ?? '',
                            'Personnel' => ($item->getLastName() ?? '') . ' ' . ($item->getFirstName() ?? ''),
                            default => ''
                        };
                    }, $ids);
                    $val = implode(' ', array_filter($val));
                }
            }

            // Multiple valeurs
            if (in_array($champ->getType(), ['select_multiple', 'relation_multiple'])) {
                $val = implode(' ', array_filter(explode(';', $val)));
            }

            if (!isset($grouped[$submissionId])) {
                $approbateurs = $formulaire->getApprobateurs() ?? [];
                $validateurs = $formulaire->getValidateurs() ?? [];
                $approbateurs = is_array($approbateurs) ? array_filter($approbateurs, 'is_numeric') : [];
                $validateurs = is_array($validateurs) ? array_filter($validateurs, 'is_numeric') : [];

                $approbateursUsers = $this->userRepository->findBy(['id' => $approbateurs]);
                $validateursUsers = $this->userRepository->findBy(['id' => $validateurs]);

                $grouped[$submissionId] = [
                    'submission_id' => $submissionId,
                    'created_at' => $createdAt,
                    'soumissionnaire' => $soumissionnaire ? [
                        'id' => $soumissionnaire->getId(),
                        'name' => ($soumissionnaire->getLastName() ?? '') . ' ' . ($soumissionnaire->getFirstName() ?? '')
                    ] : ['id' => null, 'name' => null],
                    'responses' => [],
                    'avis' => array_map(function ($user) {
                        return [
                            'id' => $user->getId(),
                            'name' => ($user->getLastName() ?? '') . ' ' . ($user->getFirstName() ?? ''),
                            'status' => 'en attente',
                            'commentaire' => null
                        ];
                    }, $approbateursUsers),
                    'decisions' => array_map(function ($user) {
                        return [
                            'id' => $user->getId(),
                            'name' => ($user->getLastName() ?? '') . ' ' . ($user->getFirstName() ?? ''),
                            'status' => 'en attente',
                            'commentaire' => null
                        ];
                    }, $validateursUsers),
                    'visa' => ['status' => 'aucun']
                ];
            }

            $grouped[$submissionId]['responses'][$nomChamp] = [
                'label' => $labelChamp,
                'valeur' => $val
            ];

            // Mise à jour des avis et décisions
            $existingAvis = $valeurChamp->getAvis() ?? [];
            foreach ($existingAvis as $avisEntry) {
                $personnelId = $avisEntry['personnel'] ?? null;
                $avisType = $avisEntry['type'] ?? 'Avis';
                if ($personnelId === null) {
                    continue;
                }
                if ($avisType === 'Avis') {
                    foreach ($grouped[$submissionId]['avis'] as &$avis) {
                        if ($avis['id'] == $personnelId) {
                            $avis['status'] = $avisEntry['avis'] ?? 'en attente';
                            $avis['commentaire'] = $avisEntry['commentaire'] ?? null;
                            break;
                        }
                    }
                } elseif ($avisType === 'Decision') {
                    foreach ($grouped[$submissionId]['decisions'] as &$decision) {
                        if ($decision['id'] == $personnelId) {
                            $decision['status'] = $avisEntry['avis'] ?? 'en attente';
                            $decision['commentaire'] = $avisEntry['commentaire'] ?? null;
                            break;
                        }
                    }
                }
            }
        }

        // Format final
        $final = [];
        foreach ($grouped as $submission) {
            $entry = [
                'submission_id' => $submission['submission_id'],
                'created_at' => $submission['created_at'],
                'soumissionnaire' => $submission['soumissionnaire'],
                'responses' => [],
                'avis' => $submission['avis'],
                'decisions' => $submission['decisions'],
                'visa' => $submission['visa']
            ];

            // Ajoute tous les champs (même absents)
            foreach ($allFieldNames as $fieldName => $label) {
                $entry['responses'][] = [
                    'label' => $label,
                    'valeur' => $submission['responses'][$fieldName]['valeur'] ?? null
                ];
            }

            // Calculer le statut visa
            $decisions = $submission['decisions'];
            if (empty($decisions)) {
                $entry['visa']['status'] = 'aucun';
            } elseif (in_array('en attente', array_column($decisions, 'status'))) {
                $entry['visa']['status'] = 'en attente';
            } else {
                $statuses = array_column($decisions, 'status');
                if (in_array('Refus', $statuses) || in_array('Défavorable', $statuses)) {
                    $entry['visa']['status'] = 'Refus';
                } elseif (count(array_unique($statuses)) === 1 && in_array($statuses[0], ['Accord', 'Favorable'])) {
                    $entry['visa']['status'] = 'Accord';
                } else {
                    $entry['visa']['status'] = 'Partiel';
                }
            }

            $final[] = $entry;
        }

        return $this->json($final, Response::HTTP_OK);
    }
}