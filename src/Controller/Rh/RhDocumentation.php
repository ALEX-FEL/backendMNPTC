<?php

namespace App\Controller\Rh;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Rh API Documentation",
    description: "Documentation for the KIAMA360 Rh Module."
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
class RhDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
