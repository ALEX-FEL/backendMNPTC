<?php
namespace App\Controller\Event;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Event API Documentation",
    description: "Documentation for the ERP Event Module."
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
class EventDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
