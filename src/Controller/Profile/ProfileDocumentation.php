<?php

namespace App\Controller\Profile;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Profile API Documentation",
    description: "Documentation for the ERP Profile Module."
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
class ProfileDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
