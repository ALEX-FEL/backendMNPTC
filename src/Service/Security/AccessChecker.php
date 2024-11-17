<?php

namespace App\Service\Security;

use App\Entity\Core\User;
use App\Repository\Core\AccessRepository;
use App\Repository\Core\RoleAccessRepository;

class AccessChecker
{
    private $accessRepository;
    private $roleAccessRepository;

    public function __construct(
        AccessRepository $accessRepository,
        RoleAccessRepository $roleAccessRepository
    )
    {
        $this->accessRepository = $accessRepository;
        $this->roleAccessRepository = $roleAccessRepository;
    }

    public function access(User $user, string $accessPage): bool
    {
        // Recuperer l'objet Access
        $access = $this->accessRepository->findOneBy(['name' => $accessPage]);

        foreach ($user->getUserRoles() as $role) {
            $accessRights = $this->roleAccessRepository->findOneBy(['role' => $role, 'access' => $access]);
            if ($accessRights) {
                return true;
            }
        }

        // foreach ($user->getUserRoles() as $role) {
        //     $accessRights = $this->roleAccessRepository->findOneBy(['role' => $role, 'access' => $access]);
        //     if ($accessRights && $accessRights->getCanDelete()) {
        //         return true;
        //     }
        // }

        return false;
    }
}
