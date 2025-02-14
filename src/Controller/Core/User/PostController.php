<?php

namespace App\Controller\Core\User;

use App\Entity\Core\UserCompte;
use App\Repository\Acct\CompteRepository;
use App\Repository\Core\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Twig\Environment;
use App\Entity\Core\User;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FileService;
use App\Service\Core\FunctionService;
use App\Service\Core\SendEmailService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "User")]
class PostController extends AbstractController
{
    public function __construct(
        private Environment $twig,
        private FileService $fileService,
        private CrudService $crudService,
        private SendEmailService $emailService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private CompteRepository $compteRepository,
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/core/users', name: 'app_core_users_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/users',
        summary: 'Creates a User resource.',
        tags: ['User'],
        description: "Creates a User resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'username', type: 'string', example: 'username'),
                        new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                        new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                        new OA\Property(property: 'locale', type: 'string', example: 'en'),
                        new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                        new OA\Property(property: 'qualite', type: 'string', example: 'Entreprise'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'Commentaire'),
                        new OA\Property(property: 'cni', type: 'string', example: 'XXXXXXXXXX'),
                        new OA\Property(property: 'rib', type: 'string', example: 'XXXXXXXXXX'),
                        new OA\Property(property: 'typeContrat', type: 'string', example: 'CDI'),
                        new OA\Property(property: 'compte_id', type: 'int', example: 1),
                        new OA\Property(property: 'about', type: 'string', example: 'About'),
                        new OA\Property(property: 'avatar', type: 'string', format: 'binary', description: 'User avatar image'),
                        new OA\Property(property: 'justificatif', type: 'string', format: 'binary', description: 'files'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'username'),
                        new OA\Property(property: 'email', type: 'string', example: 'email@example.com'),
                        new OA\Property(property: 'lastName', type: 'string', example: 'Last Name'),
                        new OA\Property(property: 'firstName', type: 'string', example: 'First Name'),
                        new OA\Property(property: 'phone', type: 'string', example: '237600000000'),
                        new OA\Property(property: 'locale', type: 'string', example: 'en'),
                        new OA\Property(property: 'sexe', type: 'string', example: 'M'),
                        new OA\Property(property: 'qualite', type: 'string', example: 'Entreprise'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'Commentaire'),
                        new OA\Property(property: 'cni', type: 'string', example: 'XXXXXXXXXX'),
                        new OA\Property(property: 'rib', type: 'string', example: 'XXXXXXXXXX'),
                        new OA\Property(property: 'typeContrat', type: 'string', example: 'CDI'),
                        new OA\Property(property: 'about', type: 'string', example: 'About'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Error 400: Bad Request.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostUser');

        // Récupérer les données
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // $dateNaiss = $this->functionService->convertToDateTimeImmutable($data['dateNaiss']);
        // dd($data['username']);
        // Vérification si les champs sont valides
        $this->functionService->entityValide($data, ['username', 'lastName', 'email']);

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Vérifier si l'entité existe déjà
        $this->functionService->entityVerify(User::class, ['username' => $data['username'], 'email' => $data['email']]);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['password', 'roles', 'isFirstLogin', 'isVerified', 'isDelete', 'createdAt', 'updatedAt']);

        // Generate a random 10 character password
        $password = $data['password'] = $this->functionService->generatePassword(); // doit etre transmis par mail a l'admin

        // Gestion de l'avatar
        if ($request->files->get('avatar')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_core_avatars_directory'), $request->files->get('avatar'));
            if ($filePath) {
                $data['avatar'] = $this->getParameter('app_uploads_core_avatars') . $filePath;
            }
        }


        // Gestion du justificatif
        if ($request->files->get('justificatif')) {
            // Téléchargez le fichier
            $filePath = $this->fileService->uploadFile($this->getParameter('app_uploads_core_justificatif_directory'), $request->files->get('justificatif'));
            if ($filePath) {
                $data['justificatif'] = $this->getParameter('app_uploads_core_justificatif') . $filePath;
            }
        }

        // $Sumtiercompte = $this->userRepository->countUserbyTier($data['compte_id']);
        // dd($Sumtiercompte);
        // $codeTier = $Sumtiercompte + 1;
        // $data['codeCompte'] = $codeTier;


        $compteID = (int) $this->compteRepository->findID($data['compte_id']);
        $lastID = (int) $this->compteRepository->findlastID($compteID) + 1;
        $code = (int) $data['compte_id'];
        $codeCompte = $lastID + $code;
        $data['codeCompte'] = $codeCompte;

        try {
            $entity = new User();

            $compte = $this->compteRepository->find($compteID);

            $entity->setFirstLogin(true);
            $data = $this->crudService->postEntity($entity, $data);

            $userCompte = new UserCompte();

            $userCompte->setUser($data);
            $userCompte->setCompte($compte);
            $userCompte->setCodeComptes($codeCompte);
            // Persiste l'entité dans la base de données
            $this->em->persist($userCompte);
            $this->em->flush();

            // Mettre à jour lastID dans la table Compte
            $compte->setLastID($lastID); // Suppose que la méthode setLastID() existe dans l'entité Compte
            $this->em->persist($compte);

            $this->em->flush();

            // dd($data);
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
                'Your Password', // Le sujet de l'email
                $body, // Le contenu de l'email en HTML
                [$this->getUser()->getEmail()],  // (optionnel) Les destinataires en copie (Cc)
                [],  // (optionnel) Les destinataires en copie cachée (Cci)
            );
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:User']);
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return parent::getUser();
    }
}
