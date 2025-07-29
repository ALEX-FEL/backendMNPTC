<?php

namespace App\Controller\Acct\SoldeIni;

use App\Entity\Acct\Compte;
use App\Entity\Acct\SoldeIni;
use App\Repository\Acct\JournalRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "SoldeIni")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private JournalRepository $journalRepository,
    ) {
    }

    #[Route('/core/soldeini', name: 'app_core_soldeini_post', methods: ['POST'])]
    #[OA\Post(
        path: '/core/soldeini',
        summary: 'Creates a SoldeIni resource.',
        tags: ['SoldeIni'],
        description: "Creates a SoldeIni resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'journal', type: 'integer', example: 1),
                    new OA\Property(property: 'initialDebit', type: 'integer', example: 0),
                    new OA\Property(property: 'initialCredit', type: 'integer', example: 40000000),
                    new OA\Property(property: 'annee', type: 'integer', example: 2024),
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
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'journal', type: 'integer', example: 1),
                        new OA\Property(property: 'initialDebit', type: 'integer', example: 0),
                        new OA\Property(property: 'initialCredit', type: 'integer', example: 40000000),
                        new OA\Property(property: 'annee', type: 'integer', example: 2024),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostSoldeIni');

        // Récupérer les données
        $data = json_decode($request->getContent(), true);


        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new SoldeIni();
            if (!empty($data['journal'])) {
                $data['journal'] = $this->journalRepository->find($data['journal']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:SoldeIni']);
    }
}