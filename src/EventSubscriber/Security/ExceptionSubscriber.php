<?php

namespace App\EventSubscriber\Security;

use App\Exception\Security\UserDeleteException;
use App\Exception\Security\UserNotVerifiedException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ExceptionSubscriber implements EventSubscriberInterface
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof UserNotVerifiedException) {
            $response = new JsonResponse([
                'code' => 403,
                'error' => 'Account not yet verified.'
            ], 403);

            $event->setResponse($response);
        }

        if ($exception instanceof UserDeleteException) {
            $response = new JsonResponse([
                'code' => 401,
                'message' => 'Invalid credentials.'
            ], 401);

            $event->setResponse($response);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'kernel.exception' => 'onKernelException',
        ];
    }
}
