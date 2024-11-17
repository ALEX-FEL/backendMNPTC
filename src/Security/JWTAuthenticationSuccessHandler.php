<?php

namespace App\Security;

use Symfony\Component\Security\Core\User\UserInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;

class JWTAuthenticationSuccessHandler
{
    public function onAuthenticationSuccess(AuthenticationSuccessEvent $event)
    {
        // Get the user from the authentication success event
        $user = $event->getUser();

        // Check if the user is an instance of UserInterface (which it should be)
        if (!$user instanceof UserInterface) {
            return;
        }

        // Get the existing data (JWT token)
        $data = $event->getData();

        // Add additional information to the response (ID and roles)
        // $data['id'] = $user->getId();
        // $data['locale'] = $user->getLocale();
        $data['roles'] = $user->getRoles();

        // Update the response data
        $event->setData($data);
    }
}
?>