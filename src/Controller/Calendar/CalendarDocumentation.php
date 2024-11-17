<?php
namespace App\Controller\Calendar;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Calendar API Documentation",
    description: "Documentation for the ERP Calendar Module."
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
class CalendarDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
