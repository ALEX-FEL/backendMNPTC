<?php

namespace App\Exception\Security;

use Symfony\Component\HttpKernel\Exception\HttpException;

class UserNotVerifiedException extends HttpException
{
    public function __construct()
    {
        parent::__construct(403, 'Account not yet verified.');
    }
}
