<?php
namespace App\Controller\Kanban;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Kanban API Documentation",
    description: "Documentation for the ERP Kanban Module."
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
class KanbanDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
