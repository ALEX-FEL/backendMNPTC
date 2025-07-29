<?php

namespace App\Controller\Acct\Engagement;

use App\Entity\Acct\Engagement;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Projet\ProjetRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Engagement")]
class GetByLivrableController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $projetRepository,
        private EngagementRepository $engagementRepository,
    ) {
    }

    #[Route('/acct/engagement_by_livrable/{id<([1-9][0-9]*)>}', name: 'app_acct_engagement_by_livrable_get', methods: ['GET'])]
    #[OA\Get(
        path: '/acct/engagement_by_livrable/{id}',
        summary: 'Retrieves a Engagement resource.',
        tags: ['Engagement'],
        description: "Retrieves a Engagement resource.",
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
                        new OA\Property(property: 'idPieceFacture', type: 'integer', example: '00011'),
                        new OA\Property(property: 'libelle', type: 'string', example: 'Achat 1'),
                        new OA\Property(property: 'mntTva', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntHt', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntTtc', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntPenal', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntNap', type: 'integer', example: 10000),
                        new OA\Property(property: 'mntIr', type: 'integer', example: 10000),
                        new OA\Property(property: 'tier', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'typeOperation', type: 'string', example: 'Marchandise', description: "'SPI', 'AG', 'SOUS TRAITANCE', 'Marchandise', 'Mission'"),
                        // new OA\Property(property: 'typeVente', type: 'string', example: 'PRODUIT', description: "'PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'"),
                        new OA\Property(property: 'dateAchat', type: 'string', format: 'date', example: '2024-11-09'),
                        // new OA\Property(property: 'statut', type: 'string', example: 'En cours', description: "'En cours', 'Paiement Effectif'"),
                        new OA\Property(property: 'projet', type: 'string', example: 1),
                        new OA\Property(property: 'commentaire', type: 'string', example: 'XXXXXXXXXXX'),
                        new OA\Property(property: 'pjFacture', type: 'string', example: '/uploads/acct/achat/creation/uniqueid.pdf', description: 'URL of the file'),
                        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00'),
                        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-11-09T12:35:32+00:00')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(int $id): Response
    {
        // Récupération de l'utilisateur connecté et vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetEngagement');
        // Appeler le service pour récupérer l'entité Engagement
        // $data = $this->crudService->getEntity(Engagement::class, $entity->getId());
        $data = $this->engagementRepository->findDataByLivrable($id);






        $dataArray = [
            'id' => $data->getId(),
            'idPieceFacture' => $data->getIdPieceFacture(),
            'libelle' => $data->getLibelle(),
            'mntTva' => $data->getMntTva(),
            'mntHt' => $data->getMntHt(),
            'mntTtc' => $data->getMntTtc(),
            'mntPenal' => $data->getMntPenal(),
            'mntNap' => $data->getMntNap(),
            'mntIr' => $data->getMntIr(),
            'isRecouvrement' => $data->isRecouvrement(),
            'tier' => $data->getTier() ? [
                'id' => $data->getTier()->getId(),
                'lastName' => $data->getTier()->getLastName(),
            ] : null,
            'journal' => $data->getJournal() ? [
                'id' => $data->getJournal()->getId(),
                'codeJnal' => $data->getJournal()->getCodeJnal(),
                'libelle' => $data->getJournal()->getLibelle(),
            ] : null,
            'typeOperation' => $data->getTypeOperation() ? [
                'id' => $data->getTypeOperation()->getId(),
                'codeCpt' => $data->getTypeOperation()->getCodeCpt(),
                'libelleCpt' => $data->getTypeOperation()->getLibelleCpt(),
            ] : null,
            'dateAchat' => $data->getDateAchat()?->format('Y-m-d H:i:s'),
            'commentaire' => $data->getCommentaire(),
            'pjFacture' => $data->getPjFacture(),
            'createdAt' => $data->getCreatedAt()->format('Y-m-d H:i:s'),
        ];


        $projet = $data->getProjet();
        if ($projet) {
            $dataArray['projet'] = [
                'id' => $projet->getId(),
                'name' => $projet->getName(),
                'budgetObjectif' => $projet->getBudgetObjectif(),
            ];
            $programme = $projet->getProgramme();
            $dataArray['Programme'] = $programme ? [
                'id' => $programme->getId(),
                'nomProgramme' => $programme->getNomProgramme(),
            ] : null;
        }


        // dd($dataArray);

        // // Ajouter les données du Programme
        // // Assuming Projet has a relation to Programme (like getProgramme())
        // if ($data->getProjet()) {
        //     $programme = $data->getProjet()->getProgramme();
        //     $dataArray['Programme'] = [
        //         'id' => $programme ? $programme->getId() : null,
        //         'nomProgramme' => $programme ? $programme->getNomProgramme() : null
        //     ];
        // }
        // Retourner la réponse JSON
        return $this->json($dataArray, 200, [], ['groups' => 'Get:Engagement']);
    }
}
