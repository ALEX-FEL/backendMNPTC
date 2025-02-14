<?php

namespace App\Controller\Profile\User;

use Twig\Environment;
use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\SendEmailService;
use App\Exception\AccessDeniedException;
use App\Exception\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PatchChangeEmail extends AbstractController
{
    public function __construct(
        private Environment $twig,
        private CrudService $crudService,
        private SendEmailService $emailService,
        private FunctionService $functionService,
    ) {
    }

    #[Route('/profile/user/change-email', name: 'app_profile_user_change_email', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/profile/user/change-email',
        summary: 'Change the email of the logged in user.',
        tags: ['User'],
        description: "Change the email of the logged in user.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'email@example.com')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Email changed successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 200, description: 'Success 200: Email changed successfully.'),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        if (!$this->getUser() || !$this->getUser()->isVerified() || $this->getUser()->isDelete()) {
            throw new AccessDeniedException();
        }

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$this->getUser()) {
            throw new EntityNotFoundException();
        }

        // Récupérer les données
        $data = json_decode($request->getContent(), true);

        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['email']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà avec un autre 'email', en excluant l'entité actuelle par son ID
        $this->functionService->entityVerify(User::class, ['email' => $data['email']]);

        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->allowFields($data, ['email']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $data = $this->crudService->patchEntity($this->getUser(), $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }
        
        // Envoi du mot de passe à l'utilisateur par email
        try {
            // Le contenu de l'email en HTML
            $body = $this->twig->render('emails/core/change_email.html.twig', [
                'fullName' => $data->getFullName(),
            ]);
            $this->emailService->sendEmail(
                $this->getParameter('app_noreply_mail'), // L'utilisateur expéditeur (adresse email)
                [$data->getEmail()],  // Les utilisateurs destinataires (tableau d'adresses emails)
                'Your MyERP Account Has Been Updated', // Le sujet de l'email
                $body, // Le contenu de l'email en HTML
                [],  // (optionnel) Les destinataires en copie (Cc)
                [],  // (optionnel) Les destinataires en copie cachée (Cci)
            );
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Email changed successfully.'], 200);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}
