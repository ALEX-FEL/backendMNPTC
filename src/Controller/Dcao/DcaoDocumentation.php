<?php

namespace App\Controller\Dcao;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Dcao API Documentation",
    description: "Documentation for the KIAMA360 Dcao Module."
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
class DcaoDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
