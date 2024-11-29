<?php

namespace App\Service\Security;

use App\Entity\Core\User;
use App\Exception\AccessDeniedException;
use App\Repository\Core\AccessRepository;
use App\Exception\ChangePasswordException;
use App\Repository\Core\RoleAccessRepository;

/**
 * Service AccessChecker
 *
 * Responsable de vérifier si un utilisateur a les droits nécessaires pour accéder 
 * à une page ou une ressource spécifique en fonction de ses rôles.
 */
class AccessChecker
{
    private $accessRepository;      // Référentiel pour les ressources ou pages (Access)
    private $roleAccessRepository;  // Référentiel pour les droits d'accès associés aux rôles

    /**
     * Constructeur
     *
     * @param AccessRepository $accessRepository            Service pour interagir avec les ressources ou pages.
     * @param RoleAccessRepository $roleAccessRepository    Service pour interagir avec les droits d'accès des rôles.
     */
    public function __construct(
        AccessRepository $accessRepository,
        RoleAccessRepository $roleAccessRepository
    ) {
        // Injection des dépendances via le constructeur
        $this->accessRepository = $accessRepository;            // Initialise le référentiel pour les ressources ou pages.
        $this->roleAccessRepository = $roleAccessRepository;    // Initialise le référentiel pour les droits d'accès des rôles.
    }

    /**
     * Vérifie si un utilisateur a les droits nécessaires pour accéder à une page ou ressource.
     *
     * @param User   $user        L'utilisateur dont l'accès est à vérifier.
     * @param bool   $isGranted   Indique si un accès explicite est déjà accordé.
     * @param string $accessPage  Le nom de la page ou de la ressource cible.
     *
     * @throws AccessDeniedException Si l'accès est refusé.
     */
    public function checker(User $user, bool $isGranted, string $accessPage): void
    {
        // Vérifie les prérequis d'accès pour l'utilisateur
        if (!$user || !$user->isVerified() || $user->isDelete()) {
            throw new AccessDeniedException();
        }

        // Vérifie les droits d'accès spécifiques si nécessaire
        if (!$isGranted && !$this->access($user, $accessPage)) {
            throw new AccessDeniedException();
        }

        if ($user->isFirstLogin()) {
            throw new ChangePasswordException();
        }
    }

    /**
     * Vérifie si un utilisateur a le droit d'accéder à une page ou ressource.
     *
     * @param User   $user       L'utilisateur concerné.
     * @param string $accessPage Le nom de la page ou ressource cible.
     *
     * @return bool Retourne `true` si l'accès est autorisé, sinon `false`.
     */
    private function access(User $user, string $accessPage): bool
    {
        // Récupère l'objet `Access` correspondant au nom de la page ou ressource
        $access = $this->accessRepository->findOneBy(['name' => $accessPage]);

        if (!$access) {
            return false; // La ressource n'existe pas
        }

        // Vérifie les droits pour chaque rôle de l'utilisateur
        foreach ($user->getUserRoles() as $role) {
            if ($this->roleAccessRepository->findOneBy(['role' => $role, 'access' => $access])) {
                return true; // Droit trouvé
            }
        }

        // foreach ($user->getUserRoles() as $role) {
        //     $accessRights = $this->roleAccessRepository->findOneBy(['role' => $role, 'access' => $access]);
        //     if ($accessRights && $accessRights->getCanDelete()) {
        //         return true;
        //     }
        // }
        
        return false; // Aucun droit trouvé
    }
}
