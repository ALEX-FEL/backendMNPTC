<?php

namespace App\Controller\Reset;

use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Repository\Core\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Core\ResetPasswordService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reset")]
class ResetPasswordController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $userRepository,
        private FunctionService $functionService,
        private ResetPasswordService $resetPasswordService,
    ) {
    }

    #[Route('/reset-password', name: 'reset_password', methods: ['POST'])]
    #[OA\Post(
        path: '/reset-password',
        summary: 'Reset password.',
        tags: ['Reset'],
        description: "Reset password.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'token', type: 'string', example: 'token'),
                    new OA\Property(property: 'password', type: 'string', example: 'password')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Password successfully reset.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: Password successfully reset.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function resetPassword(Request $request): JsonResponse
    {
        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['token', 'password']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        $user = $this->userRepository->findOneBy(['resetToken' => $data['token']]);

        if (!$user || !$this->resetPasswordService->isTokenValid($user->getResetTokenExpiresAt())) {
            return $this->json(['code' => 400, 'message' => 'Invalid or expired token'], 400);
        }

        $user->setPassword(password_hash($data['password'], PASSWORD_BCRYPT)); // Utilisez un encodeur Symfony si disponible
        $user->setResetToken(null);
        $user->setResetTokenExpiresAt(null);
        $this->em->flush();

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Password successfully reset.'], 200);
    }

}
