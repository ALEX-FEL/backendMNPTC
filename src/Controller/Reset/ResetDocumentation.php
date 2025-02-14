<?php

namespace App\Controller\Reset;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Reset API Documentation",
    description: "Documentation for the ERP Reset Module."
)]
#[OA\Server(
    url: "/",
)]
class ResetDocumentation
{
    // Classe vide servant uniquement pour les annotations OpenAPI du module User
}
