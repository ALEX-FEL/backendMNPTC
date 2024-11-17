<?php
namespace App\Controller\Social;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Social API Documentation",
    description: "Documentation for the ERP Social Module."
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
class SocialDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
