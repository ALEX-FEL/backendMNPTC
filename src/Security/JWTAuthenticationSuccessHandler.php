<?php

namespace App\Security;

use App\Repository\Core\AccessRepository;
use App\Repository\Core\RoleRepository;
use Symfony\Component\Security\Core\User\UserInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;

/**
 * Security JWTAuthenticationSuccessHandler
 *
 * Gère le succès de l'authentification via JWT.
 * Cette classe est utilisée pour personnaliser la réponse envoyée au client après une authentification réussie.
 * Généralement, elle renvoie un JWT au client dans les en-têtes ou le corps de la réponse.
 */
class JWTAuthenticationSuccessHandler
{
    private AccessRepository $accessRepository;
    private RoleRepository $roleRepository;

    public function __construct(AccessRepository $accessRepository, RoleRepository $roleRepository)
    {
        $this->accessRepository = $accessRepository;
        $this->roleRepository = $roleRepository;
    }
    /**
     * Méthode appelée lorsque l'authentification réussit.
     * Permet de modifier les données renvoyées après une authentification avec succès.
     *
     * @param AuthenticationSuccessEvent $event L'événement déclenché lors de l'authentification réussie.
     */
    public function onAuthenticationSuccess(AuthenticationSuccessEvent $event)
    {
        // Récupère l'utilisateur authentifié depuis l'événement
        $user = $event->getUser();

        // Vérifie si l'utilisateur est une instance de UserInterface (requis par le système d'authentification)
        if (!$user instanceof UserInterface) {
            // Si ce n'est pas le cas, on quitte la méthode sans effectuer d'action
            return;
        }

        // Récupère les données actuelles de la réponse, qui contiennent généralement le token JWT
        $data = $event->getData();

        // Ajoute des informations supplémentaires à la réponse
        // Exemple : Ajouter l'ID de l'utilisateur et sa langue (locale)
        // Décommenter si nécessaire pour inclure ces champs
        $data['id'] = $user->getId();            // Ajout de l'ID utilisateur
        $data['username'] = $user->getUsername();            // Ajout de l'username utilisateur
        $data['email'] = $user->getEmail();            // Ajout de l'email utilisateur
        $data['lastName'] = $user->getLastName();            // Ajout du lastName utilisateur
        $accesses = $this->accessRepository->findforUserData($user->getId());
        $poste = $this->roleRepository->findFirstUserRole($user->getId());
        $departement = $this->roleRepository->findFirstUserDepartement($poste);
        $data['poste'] = $poste ?? 'Non défini';
        $data['departement'] = $departement ?? 'Non défini';

        $accessData = [];

        foreach ($accesses as $access) {
            $accessId = $access->getId();

            // Initialisation si c'est la première fois qu'on voit cet access
            if (!isset($accessData[$accessId])) {
                $accessData[$accessId] = [
                    'id' => $accessId,
                    'name' => $access->getName(),
                    'ajout' => false,
                    'edition' => false,
                    'suppression' => false,
                ];
            }

            // On passe en revue tous les RoleAccess liés à cet Access
            foreach ($access->getRoleAccess() as $roleAccess) {
                // Ne prendre en compte que les RoleAccess liés à l'utilisateur (filtre déjà fait dans la requête)
                $accessData[$accessId]['ajout'] = $accessData[$accessId]['ajout'] || $roleAccess->getAjout();
                $accessData[$accessId]['edition'] = $accessData[$accessId]['edition'] || $roleAccess->getEdition();
                $accessData[$accessId]['suppression'] = $accessData[$accessId]['suppression'] || $roleAccess->isSuppression();
            }
        }

        $data['access'] = array_values($accessData); 
        // $data['locale'] = $user->getLocale();    // Ajout de la langue préférée de l'utilisateur
        // $data['roles'] = $user->getRoles();         // Ajout des rôles de l'utilisateur à la réponse

        // Met à jour les données de la réponse avec les informations ajoutées
        $event->setData($data);
    }
}
?>