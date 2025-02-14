<?php

namespace App\EventListener;

use App\Entity\Core\LogAction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class LogListener
{
    private EntityManagerInterface $entityManager;
    private TokenStorageInterface $tokenStorage;
    private RequestStack $requestStack;

    // Tableau des catégories
    private array $categories = [
        'User' => 'Gestion des utilisateurs',
        'Paiement' => 'Finance',
        'Commande' => 'Ventes',
        'Produit' => 'Inventaire',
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

    public function __construct(EntityManagerInterface $entityManager, TokenStorageInterface $tokenStorage, RequestStack $requestStack)
    {
        $this->entityManager = $entityManager;
        $this->tokenStorage = $tokenStorage;
        $this->requestStack = $requestStack;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        $excludedRoutes = ['/logs', '/login', '/password-reset', '/api-login'];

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
        $log->setCreatedAt();

        // Ajouter les données de la requête (query, body)
        $log->setRequestData([
            'query' => $request->query->all(),
            'body' => $request->request->all()
        ]);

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

        // Suppression logique (PATCH)
        if (strpos($pathInfo, '/delete-logical/') !== false && $request->getMethod() === 'PATCH') {
            $actionType = 'delete_logical';
        }

        // Restauration logique (PATCH)
        if (strpos($pathInfo, '/restore-logical/') !== false && $request->getMethod() === 'PATCH') {
            $actionType = 'restore_logical';
        }

        // Création (POST)
        if ($request->getMethod() === 'POST' && !$entityId) {
            $actionType = 'create';
        }

        // Modification (POST ou PATCH, en fonction de l'ID ou de l'URL)
        if (($request->getMethod() === 'POST' || $request->getMethod() === 'PATCH') && $entityId) {
            $actionType = 'update';
        }

        // Ajouter l'action spécifique dans le log
        if ($actionType) {
            $log->setRequestData(array_merge($log->getRequestData(), ['actionType' => $actionType]));
        }

        // Dynamique : Récupérer le nom de l'entité à partir de la requête
        $entityName = $this->getEntityNameFromRequest($request);

        // Ajouter l'entité dynamique et sa catégorie au log
        if ($entityName) {
            $category = $this->categories[$entityName] ?? 'Non défini'; // Si la catégorie n'existe pas, utiliser 'Non défini'
            $entityData[] = [
                'entity' => $entityName,
                'id' => $entityId,
                'category' => $category // Ajouter la catégorie à l'entité
            ];
            $log->setEntitiesData($entityData);
        }

        // Persister et flusher le log dans la base de données
        $this->entityManager->persist($log);

        // Si l'action est une création, l'ID n'existe pas encore dans la requête, donc après le flush, on met à jour l'ID
        if ($actionType === 'create') {
            $this->entityManager->flush(); // Persiste la nouvelle entité
            $createdEntityId = $log->getId(); // Récupère l'ID de l'entité créée
            $log->setEntitiesData([
                ['entity' => $entityName, 'id' => $createdEntityId, 'category' => $category] // Ajouter la catégorie
            ]);
            $this->entityManager->flush(); // Flusher à nouveau pour mettre à jour les logs avec l'ID
        } else {
            try {
                $this->entityManager->flush();
            } catch (\Exception $e) {
                // Afficher une erreur si la sauvegarde échoue
                echo 'Erreur lors de la sauvegarde du log : ' . $e->getMessage();
            }
        }
    }

    // Méthode pour obtenir dynamiquement le nom de l'entité à partir de la requête
    private function getEntityNameFromRequest($request): ?string
    {
        // Exemple : vous pouvez ajouter plus de logique ici pour détecter dynamiquement l'entité en fonction de l'URL ou d'autres données.
        if (strpos($request->getPathInfo(), '/projet/piece_jointe') !== false) {
            return 'PieceJointe';
        }

        if (strpos($request->getPathInfo(), '/projet/actualite') !== false) {
            return 'Actualite';
        }

        if (strpos($request->getPathInfo(), '/projet/tache') !== false) {
            return 'Tache';
        }

        if (strpos($request->getPathInfo(), '/projet/projet') !== false) {
            return 'Projet';
        }

        if (strpos($request->getPathInfo(), '/projet/indicateur') !== false) {
            return 'Indicateur';
        }

        if (strpos($request->getPathInfo(), '/projet/livrable') !== false) {
            return 'Livrable';
        }

        if (strpos($request->getPathInfo(), '/projet/programme') !== false) {
            return 'Programme';
        }

        if (strpos($request->getPathInfo(), '/projet/type_prestation') !== false) {
            return 'TypePrestation';
        }

        return null;
    }
}
