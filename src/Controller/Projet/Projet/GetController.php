<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $ProjetRepository,
    ) {
    }

    #[Route('/projet/projet/{id<([1-9][0-9]*)>}', name: 'app_projet_projet_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/projet/{id}',
        summary: 'Retrieves a Projet resource.',
        tags: ['Projet'],
        description: "Retrieves a Projet resource.",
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'integer', example: 'Peojet XXX'),
                        new OA\Property(property: 'budgetObjectif', type: 'string', example: 1500000),
                        new OA\Property(property: 'projetAssocier', type: 'integer', example: 80),
                        new OA\Property(property: 'marcheDcao', type: 'integer', example: 81),
                        new OA\Property(property: 'client', type: 'integer', example: 200),
                        new OA\Property(property: 'montant', type: 'integer', example: 1500000),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2024-11-09'),
                        new OA\Property(property: 'duree', type: 'integer', example: 90),
                        new OA\Property(property: 'ficheValidation', type: 'string', example: "/uploads/acct/achat/creation/uniqueid.pdf"),
                        new OA\Property(property: 'gestionnaire', type: 'integer', example: 1),
                        new OA\Property(property: 'delegue', type: 'integer', example: 354),
                        new OA\Property(property: 'superviseur', type: 'integer', example: 345),
                        new OA\Property(property: 'indicateur', type: 'integer', example: 1),
                        new OA\Property(property: 'Programme', type: 'integer', example: 1),
                        new OA\Property(property: 'groupeTravail', type: 'integer', example: 1),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    // public function data(Projet $entity): Response
    // {
    //     // Récupération de l'utilisateur connecté et vérification des droits d'accès
    //     $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetProjet');
    //     // Appeler le service pour récupérer les données

    //     $data[] = $this->crudService->getEntity(Projet::class, $entity->getId());
    //     // $data['user'] = $this->getUser();

    //     // Retourner la réponse JSON
    //     return $this->json($data, 200, [], ['groups' => ['Get:Projet']]);
    // }


    public function data(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetProjet');

        // Récupérer le projet ET les délégués via la méthode du repository
        $result = $this->ProjetRepository->findProjetWithDelegues($id);

        if (!$result) {
            return $this->json(['message' => 'Projet non trouvé'], 404);
        }

        $data = [
            'projet' => $result['projet'],
            'delegues' => $result['delegues'],
        ];

        return $this->json($data, 200, [], ['groups' => ['Get:Projet']]);
    }







}
