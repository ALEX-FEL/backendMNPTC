<?php

namespace App\Controller\Reset;

use Twig\Environment;
use OpenApi\Attributes as OA;
use App\Service\Core\FunctionService;
use App\Service\Core\SendEmailService;
use App\Repository\Core\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Core\ResetPasswordService;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Reset")]
class ResetPasswordRequestController extends AbstractController
{
    public function __construct(
        private Environment $twig,
        private SendEmailService $emailService,
        private EntityManagerInterface $em,
        private UserRepository $userRepository,
        private FunctionService $functionService,
        private ResetPasswordService $resetPasswordService,
    ) {
    }

    #[Route('/reset-password-request', name: 'reset_password_request', methods: ['POST'])]
    #[OA\Post(
        path: '/reset-password-request',
        summary: 'Reset password request.',
        tags: ['Reset'],
        description: "Reset password request.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'email@kiama.cm')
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
                        new OA\Property(property: 'message', type: 'string', example: 'Reset link sent.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: Reset link sent.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
        ]
    )]
    public function requestResetPassword(Request $request): JsonResponse
    {
        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['email']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        $user = $this->userRepository->findOneBy(['email' => $data['email']]);
        if (!$user) {
            // throw new EntityNotFoundException();
            return $this->json(['code' => 200, 'message' => 'Reset link sent.'], 200);
        }

        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->allowFields($data, ['email']);

        $token = $this->resetPasswordService->generateToken();
        $user->setResetToken($token);
        $user->setResetTokenExpiresAt((new \DateTime())->modify('+1 hour'));
        $this->em->flush();

        $link = sprintf('%s/reset-password/reset/%s', $this->getParameter('app_front_url'), $token);

        // Envoi du lien de reinitialisation par email
        try {
            // Le contenu de l'email en HTML
            $body = $this->twig->render('emails/core/reset_password.html.twig', [
                'fullName' => $user->getFullName(),
                'link' => $link,
            ]);
            $this->emailService->sendEmail(
                $this->getParameter('app_noreply_mail'), // L'utilisateur expéditeur (adresse email)
                [$data['email']],  // Les utilisateurs destinataires (tableau d'adresses emails)
                'Reset Your Password', // Le sujet de l'email
                $body, // Le contenu de l'email en HTML
                [],  // (optionnel) Les destinataires en copie (Cc)
                [],  // (optionnel) Les destinataires en copie cachée (Cci)
            );
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Reset link sent.'], 200);
    }
}
