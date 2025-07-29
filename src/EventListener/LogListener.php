<?php

namespace App\EventListener;

use App\Entity\Core\LogAction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Psr\Log\LoggerInterface;

class LogListener
{
    private EntityManagerInterface $entityManager;
    private TokenStorageInterface $tokenStorage;
    private RequestStack $requestStack;
    private LoggerInterface $logger;

    // Tableau des catégories
    private array $categories = [
        'User' => 'Gestion des utilisateurs',
        'Paiement' => 'Comptabilité',
        'Commande' => 'Comptabilité',
        'Produit' => 'Comptabilité',
        'Compte' => 'Comptabilité',
        'Engagement' => 'Comptabilité',
        'EtapeCreance' => 'Comptabilité',
        'Journal' => 'Comptabilité',
        'LiaisonEtapeCreance' => 'Comptabilité',
        'Recouvrement' => 'Comptabilité',
        'Soldelni' => 'Comptabilité',
        'Access' => 'Gestion du système',
        'Departement' => 'Gestion du système',
        'Log' => 'Gestion du système',
        'LogAction' => 'Gestion du système',
        'Role' => 'Gestion du système',
        'RoleAccess' => 'Gestion du système',
        'TableLog' => 'Gestion du système',
        'UserCompte' => 'Gestion du système',
        'UserRole' => 'Gestion du système',
        'Actualite' => 'Gestion de projet',
        'Commentaire' => 'Gestion de projet',
        'DifficultEkencontre' => 'Gestion de projet',
        'Indicateur' => 'Gestion de projet',
        'Livrable' => 'Gestion de projet',
        'Piecelointe' => 'Gestion de projet',
        'Programme' => 'Gestion de projet',
        'Projet' => 'Gestion de projet',
        'Tache' => 'Gestion de projet',
        'TypePrestation' => 'Gestion de projet',
    ];

    public function __construct(EntityManagerInterface $entityManager, TokenStorageInterface $tokenStorage, RequestStack $requestStack, LoggerInterface $logger)
    {
        $this->entityManager = $entityManager;
        $this->tokenStorage = $tokenStorage;
        $this->requestStack = $requestStack;
        $this->logger = $logger;
    }

    private function getRequestBody(Request $request)
    {
        // Vérifier le type de contenu via l'en-tête 'Content-Type'
        $contentType = $request->headers->get('content-type');

        // Si le type de contenu est JSON
        if (strpos($contentType, 'application/json') !== false) {
            return json_decode($request->getContent(), true); // Retourne les données JSON en tableau
        }

        // Si le type de contenu est formulaire classique (application/x-www-form-urlencoded)
        return $request->request->all(); // Retourne les données POST sous forme de tableau
    }


    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        $excludedRoutes = ['/logs', '/login', '/password-reset', '/api-login', '/logger'];

        // Ignorer les requêtes GET
        if ($request->getMethod() === 'GET') {
            return;
        }

        // Ignore certaines routes pour ne pas enregistrer de logs pour des pages spécifiques
        foreach ($excludedRoutes as $route) {
            if (strpos($request->getPathInfo(), $route) !== false) {
                return;
            }
        }

        // Créer un nouvel objet de LogAction
        $log = new LogAction();
        $log->setMethod($request->getMethod());
        $log->setUrl($request->getUri());
        $log->setCreatedAt(new \DateTime());

        // Récupérer le corps de la requête avec getRequestBody (méthode personnalisée)
        $bodyData = $this->getRequestBody($request); // Utiliser ta méthode personnalisée
        $requestData = [
            'query' => $request->query->all(),
            'body' => $bodyData // Utiliser le corps récupéré
        ];

        $log->setRequestData($requestData);

        // Capture de l'utilisateur connecté (si présent)
        $user = $this->tokenStorage->getToken()?->getUser();
        if ($user) {
            $log->setUser($user);
        }

        // Identifier l'action de type (création, modification, suppression logique ou physique)
        $actionType = null;
        $pathInfo = $request->getPathInfo();
        $entityId = $request->get('id'); // Récupère l'ID depuis la route (si présent)

        // Suppression physique (DELETE)
        if ($request->getMethod() === 'DELETE' && $entityId) {
            $actionType = 'delete_physical';
        }


        // Création (POST)
        if ($request->getMethod() === 'POST' && !$entityId) {
            $actionType = 'create';
        }

        // Modification (POST ou PATCH, en fonction de l'ID ou de l'URL)
        if (($request->getMethod() === 'POST' || $request->getMethod() === 'PATCH') && $entityId) {
            $actionType = 'update';
        }
        // Suppression logique (PATCH)
        if (strpos($pathInfo, '/delete-logical/') !== false && $request->getMethod() === 'PATCH') {
            $actionType = 'delete_logical';
        }

        // Restauration logique (PATCH)
        if (strpos($pathInfo, '/restore-logical/') !== false && $request->getMethod() === 'PATCH') {
            $actionType = 'restore_logical';
        }

        // Ajouter l'action spécifique dans le log
        if ($actionType) {
            $log->setRequestData(array_merge($log->getRequestData(), ['actionType' => $actionType]));
        }

        // Dynamique : Récupérer le nom de l'entité à partir de la requête
        $entityName = $this->getEntityNameFromRequest($request);
        $category = null; // Définir la variable $category

        // Initialiser entityData comme tableau
        $entityData = [];

        // Ajouter l'entité dynamique et sa catégorie au log
        if ($entityName) {
            // Vérifier si l'entité existe dans le tableau des catégories
            $category = $this->categories[$entityName] ?? 'Non défini'; // Si la catégorie n'existe pas, utiliser 'Non défini'

            // Ajouter les données de l'entité dans l'array
            $entityData[] = [
                'entity' => $entityName,
                'id' => $entityId,
                'category' => $category // Ajouter la catégorie à l'entité
            ];

            // Ajouter l'entité et ses informations au log
            $log->setEntitiesData($entityData);
        }

        // Persister et flusher le log dans la base de données
        try {
            $this->entityManager->persist($log);
            $this->entityManager->flush();

            // Si l'action est une création et qu'aucun ID n'est fourni dans la requête
            if ($actionType === 'create' && $entityId === null) {
                // Récupérer le corps de la requête
                $bodyData = $this->getRequestBody($request);

                // Vérifier si l'entité contient un ID après sa création
                if (isset($bodyData['id'])) {
                    $entityId = $bodyData['id'];
                } else {
                    // Trouver dynamiquement l'entité avec le bon namespace
                    $possibleNamespaces = ['Core', 'Projet', 'Acct'];
                    $entity = null;

                    foreach ($possibleNamespaces as $namespace) {
                        $className = "App\\Entity\\{$namespace}\\{$entityName}";
                        if (class_exists($className)) {
                            $entity = $this->entityManager->getRepository($className)->findOneBy([], ['id' => 'DESC']);
                            break;
                        }
                    }

                    if ($entity) {
                        $entityId = $entity->getId() + 1;
                    }
                }

                // Vérifier si l'ID a été correctement récupéré
                if ($entityId !== null) {
                    $log->setEntitiesData([
                        ['entity' => $entityName, 'id' => $entityId, 'category' => $category]
                    ]);
                    $this->entityManager->flush();
                } else {
                    $this->logger->warning("Impossible de récupérer l'ID pour {$entityName}");
                }
            }
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de la sauvegarde du log : ' . $e->getMessage());
        }



    }

    // Méthode pour obtenir dynamiquement le nom de l'entité à partir de la requête
    private function getEntityNameFromRequest(Request $request): ?string
    {
        $patterns = [
            '/^\/acct\/compte/' => 'Compte',
            '/^\/acct\/engagement/' => 'Engagement',
            '/^\/acct\/etape_creance/' => 'EtapeCreance',
            '/^\/acct\/journal/' => 'Journal',
            '/^\/acct\/liaison_etape_creance/' => 'LiaisonEtapeCreance',
            '/^\/acct\/paiement/' => 'Paiement',
            '/^\/acct\/recouvrement/' => 'Recouvrement',
            '/^\/acct\/soldelni/' => 'Soldelni',
            '/^\/core\/access/' => 'Access',
            '/^\/core\/departement/' => 'Departement',
            '/^\/core\/log/' => 'Log',
            '/^\/core\/log_action/' => 'LogAction',
            '/^\/core\/role/' => 'Role',
            '/^\/core\/role_access/' => 'RoleAccess',
            '/^\/core\/table_log/' => 'TableLog',
            '/^\/core\/user/' => 'User',
            '/^\/core\/user_compte/' => 'UserCompte',
            '/^\/core\/user_role/' => 'UserRole',
            '/^\/projet\/actualite/' => 'Actualite',
            '/^\/projet\/commentaire/' => 'Commentaire',
            '/^\/projet\/difficulte_rencontree/' => 'DifficulteRencontree',
            '/^\/projet\/indicateur/' => 'Indicateur',
            '/^\/projet\/livrable/' => 'Livrable',
            '/^\/projet\/piece_jointe/' => 'PieceJointe',
            '/^\/projet\/programme/' => 'Programme',
            '/^\/projet\/projet/' => 'Projet',
            '/^\/projet\/tache/' => 'Tache',
            '/^\/projet\/type_prestation/' => 'TypePrestation'
        ];

        // Ajouter du logging pour vérifier la correspondance du chemin de la requête
        $this->logger->info('Vérification du nom d\'entité pour la requête: ' . $request->getPathInfo());

        foreach ($patterns as $pattern => $entityName) {
            if (preg_match($pattern, $request->getPathInfo())) {
                $this->logger->info('Entité trouvée: ' . $entityName); // Log de l'entité trouvée
                return $entityName;
            }
        }

        // Si aucune correspondance n'est trouvée
        $this->logger->info('Aucune entité trouvée pour la requête.');
        return null;
    }
}
