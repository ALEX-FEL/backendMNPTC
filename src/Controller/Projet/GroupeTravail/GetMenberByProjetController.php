<?php

namespace App\Controller\Projet\GroupeTravail;

use App\Entity\Projet\Projet;
use App\Repository\Projet\GroupeTravailRepository;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "GroupeTravail")]
class GetMenberByProjetController extends AbstractController
{
    public function __construct(
        private GroupeTravailRepository $groupeTravailRepository,
    ) {
    }


   #[Route('/projet/groupe_travail_by_projet/{id}', name: 'app_projet_groupe_travail_by_projet_get', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/groupe_travail_by_projet/{id}',
        summary: 'Récupère les membres d\'un groupe de travail lié à un projet.',
        tags: ['GroupeTravail'],
        description: "Retrieves a GroupeTravail resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du projet',
                schema: new OA\Schema(type: 'integer', example: 23)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liste des membres récupérée avec succès.',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'firstName', type: 'string'),
                        ]
                    )
                )
            )
        ]
    )]

    public function __invoke(Projet $projet): Response
    {
        $membres = $this->groupeTravailRepository->getMembresFromProjet($projet);

        return $this->json($membres, Response::HTTP_OK, [], ['groups' => ['Select:Membre']]);
    }

}
