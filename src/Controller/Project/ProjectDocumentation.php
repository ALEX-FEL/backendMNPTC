<?php
namespace App\Controller\Project;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Project API Documentation",
    description: "Documentation for the ERP Project Module."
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
class ProjectDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
