<?php

namespace App\Controller\Acct;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Acct API Documentation",
    description: "Documentation for the KIAMA360 Core Module."
)]
#[OA\Server(
    url: "/",
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT",
    description: "Enter your JWT token for authentication"
)]
class AcctDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
