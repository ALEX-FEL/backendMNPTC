<?php

namespace App\EventListener\Security;

use App\Exception\Security\UserDeleteException;
use App\Exception\Security\UserNotVerifiedException;
use Symfony\Component\Security\Core\User\UserInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;

class JWTCreatedListener
{
    public function onJWTCreated(JWTCreatedEvent $event): void
    {
        $user = $event->getUser();

        // Check if the user is an instance of UserInterface (which it should be)
        if (!$user instanceof UserInterface) {
            return;
        }

        if ($user instanceof UserInterface && $user->isDelete()) {
            throw new UserDeleteException();
        }

        if ($user instanceof UserInterface && !$user->isVerified()) {
            throw new UserNotVerifiedException();
        }
    }
}
