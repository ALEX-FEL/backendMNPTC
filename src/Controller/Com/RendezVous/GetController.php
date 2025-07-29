<?php

namespace App\Controller\Com\RendezVous;

use App\Entity\Com\RendezVous;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "RendezVous")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/com/rendez_vous/{id<([1-9][0-9]*)>}', name: 'app_com_rendez_vous_get', methods: ['GET'])]
    #[OA\Get(
        path: '/com/rendez_vous/{id}',
        summary: 'Retrieves a rendez_vous resource.',
        tags: ['RendezVous'],
        description: "Retrieves a rendez_vous resource.",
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
                        new OA\Property(property: 'personnel', type: 'integer', example: 1),
                        new OA\Property(property: 'projet', type: 'integer', example: 80),
                        new OA\Property(property: 'dateDebut', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'dateFin', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'strategieObtention', type: 'string', example: 'strategieObtention XXXX'),
                        new OA\Property(property: "statut", type: "string", enum: ['Oui', 'Non'], example: "Oui"),
                        new OA\Property(property: 'objectifSpecifique', type: 'string', example: 'objectifSpecifique XXX'),
                        new OA\Property(property: 'personneRencontre', type: 'string', example: 'M. XXXX'),
                        new OA\Property(property: 'dificulteRencontre', type: 'string', example: 'dificulteRencontre XXXX'),
                        new OA\Property(property: 'objectifSuivant', type: 'string', example: 'objectifSuivant XXXX'),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'montantDepense', type: 'integer', example: 1000),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(RendezVous $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetRendezVous');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(RendezVous::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:RendezVous']]);
    }
}
