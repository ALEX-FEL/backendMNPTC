<?php

namespace App\Logger;

use Monolog\Logger;
use Monolog\LogRecord;
use App\Entity\Core\Log;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Handler\AbstractProcessingHandler;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class DoctrineLogHandler extends AbstractProcessingHandler
{
    private EntityManagerInterface $em;
    private TokenStorageInterface $tokenStorage;
    private AuthorizationCheckerInterface $authChecker;

    public function __construct(
        EntityManagerInterface $em,
        TokenStorageInterface $tokenStorage,
        AuthorizationCheckerInterface $authChecker,
        int $level = Logger::DEBUG,
        bool $bubble = true
    ) {
        parent::__construct($level, $bubble);
        $this->em = $em;
        $this->tokenStorage = $tokenStorage;
        $this->authChecker = $authChecker;
    }

    protected function write(LogRecord $record): void
    {
        $token = $this->tokenStorage->getToken();
        $user = $token ? $token->getUser() : null;

        $log = new Log();
        $log->setUser($user);
        $log->setLevel($record->level->getName());
        $log->setMessage($record->message);
        $log->setContext($record->context);
        $log->setChannel($record->channel);

        $this->em->persist($log);
        $this->em->flush();
    }
}

