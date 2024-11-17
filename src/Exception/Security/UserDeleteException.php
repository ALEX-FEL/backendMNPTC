<?php

namespace App\Exception\Security;

use Symfony\Component\HttpKernel\Exception\HttpException;

class UserDeleteException extends HttpException
{
    public function __construct()
    {
        parent::__construct(401, 'Invalid credentials.');
    }
}
