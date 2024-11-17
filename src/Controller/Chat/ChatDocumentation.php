<?php
namespace App\Controller\Chat;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Chat API Documentation",
    description: "Documentation for the ERP Chat Module."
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
class ChatDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
