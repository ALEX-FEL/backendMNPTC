<?php
namespace App\Controller\Ecommerce;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Ecommerce API Documentation",
    description: "Documentation for the ERP Ecommerce Module."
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
class EcommerceDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
