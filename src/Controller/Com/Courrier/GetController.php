<?php

namespace App\Controller\Com\Courrier;

use App\Entity\Com\Courrier;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Courrier")]
class GetController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
    ) {
    }

    #[Route('/com/courrier/{id<([1-9][0-9]*)>}', name: 'app_com_courrier_get', methods: ['GET'])]
    #[OA\Get(
        path: '/com/courrier/{id}',
        summary: 'Retrieves a courrier resource.',
        tags: ['Courrier'],
        description: "Retrieves a courrier resource.",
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
                        new OA\Property(property: 'dateCourriers', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'reference', type: 'string', example: 'reference XXXX'),
                        new OA\Property(property: 'numOrdre', type: 'integer', example: 1),
                        new OA\Property(property: 'objet', type: 'string', example: 'objet XXXX'),
                        new OA\Property(property: "type", type: "string", enum: ['Entrant', 'Sortant'], example: "Entrant"),
                        new OA\Property(property: 'origine', type: 'string', example: 'origine'),
                        new OA\Property(property: 'destinataire', type: 'string', example: 'destinataire'),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'commentaire XXXX'),
                        new OA\Property(property: "delaiTraitement", type: "string", enum: ['01 Jour', '02 Jours', '03 Jours', '07 Jours'], example: "01 Jour"),
                        new OA\Property(property: 'pj', type: 'string', format: 'binary', description: 'URL of the file'),
                        new OA\Property(property: 'responsableTraitement', type: 'integer', example: 1),
                        new OA\Property(property: 'unite', type: 'integer', example: 1),
                        new OA\Property(property: 'dateTraitement', type: 'string', format: 'date', example: '2025-01-09'),
                        new OA\Property(property: 'refCourrierTraite', type: 'string', example: 'refCourrierTraite XXXX'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Courrier $entity): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCourrier');
        // Appeler le service pour récupérer les données

        $data[] = $this->crudService->getEntity(Courrier::class, $entity->getId());
        // $data['user'] = $this->getUser();

        // Retourner la réponse JSON
        return $this->json($data, 200, [], ['groups' => ['Get:Courrier']]);
    }
}
