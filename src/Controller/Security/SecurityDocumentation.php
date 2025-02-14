<?php

namespace App\Controller\Security;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Login API Documentation",
    description: "Documentation for the ERP Security Module."
)]
#[OA\Server(
    url: "/",
)]
class SecurityDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
