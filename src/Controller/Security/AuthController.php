<?php

namespace App\Controller\Security;

use OpenApi\Attributes as OA;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[OA\Tag(name: "Login Check")]
class AuthController
{
    #[Route('/login', name: 'api_login', methods: ['POST'])]
    #[OA\Post(
        path: "/login",
        summary: "Creates a user token.",
        tags: ['Login Check'],
        description: "Creates a user token.",
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "username", type: "string", example: 'test1'),
                    new OA\Property(property: "password", type: "string", example: '1234')
                ],
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "JWT token returned.",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "token", type: "string", example: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Invalid credentials."
            )
        ]
    )]
    public function login(): JsonResponse
    {
        // Simulation pour Swagger uniquement
        return new JsonResponse([
            'token' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...',
        ]);
    }
}
