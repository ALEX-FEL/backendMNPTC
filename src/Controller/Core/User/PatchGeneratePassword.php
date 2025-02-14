<?php

namespace App\Controller\Core\User;

use Twig\Environment;
use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\SendEmailService;
use App\Exception\EntityNotFoundException;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PatchGeneratePassword extends AbstractController
{
    public function __construct(
        private Environment $twig,
        private CrudService $crudService,
        private SendEmailService $emailService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/core/users/generate-new-password/{id<([1-9][0-9]*)>}', name: 'app_core_users_generate_new_password', methods: ['PATCH'])]
    #[OA\Patch(
        path: '/core/users/generate-new-password/{id}',
        summary: 'Generate new password.',
        tags: ['User'],
        description: "Generate new password.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'The entity ID',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'code', type: 'integer', example: 200),
                        new OA\Property(property: 'message', type: 'string', example: 'Password generate successfully.'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(User $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GenerateNewPasswordUser');

        // 404 Not Found: Si la ressource n'existe pas.
        if (!$entity) {
            throw new EntityNotFoundException();
        }

        // Generate a random 10 character password
        $password = $data['password'] = $this->functionService->generatePassword(); // doit etre transmis par mail a l'admin
        
        // Autoriser uniquement certains champs modifiables
        $data = $this->functionService->allowFields($data, ['password']);

        // Mettre à jour l'entité avec les données reçues
        try {
            $entity->setFirstLogin(true);
            $data = $this->crudService->patchEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Envoi du mot de passe à l'utilisateur par email
        try {
            // Le contenu de l'email en HTML
            $body = $this->twig->render('emails/core/new_password.html.twig', [
                'username' => $data->getUserName(),
                'fullName' => $data->getFullName(),
                'password' => $password,
            ]);
            $this->emailService->sendEmail(
                $this->getParameter('app_noreply_mail'), // L'utilisateur expéditeur (adresse email)
                [$data->getEmail()],  // Les utilisateurs destinataires (tableau d'adresses emails)
                'Your New Password', // Le sujet de l'email
                $body, // Le contenu de l'email en HTML
                [$this->getUser()->getEmail()],  // (optionnel) Les destinataires en copie (Cc)
                [],  // (optionnel) Les destinataires en copie cachée (Cci)
            );
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json(['code' => 200, 'message' => 'Password generate successfully.'], 200);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}
