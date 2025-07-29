<?php

namespace App\Controller\Forms;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Forms API Documentation",
    description: "Documentation for the KIAMA360 Forms Module."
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
class FormsDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
