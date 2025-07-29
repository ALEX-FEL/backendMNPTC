<?php

namespace App\Controller\Rh\EvalMensuel;

use App\Entity\Rh\EvalMensuel;
use App\Repository\Core\UserRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\Core\FileService;

#[OA\Tag(name: "EvalMensuel")]
class PostController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private FileService $fileService,
        private UserRepository $userRepository,
    ) {
    }

    #[Route('/rh/eval_mensuel', name: 'app_core_eval_mensuel_post', methods: ['POST'])]
    #[OA\Post(
        path: '/rh/eval_mensuel',
        summary: 'Creates a EvalMensuel resource.',
        tags: ['EvalMensuel'],
        description: "Creates a EvalMensuel resource.",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'personnel', type: 'integer', example: 1),
                        new OA\Property(property: 'annee', type: 'integer', example: 1),
                        new OA\Property(property: 'mois', type: 'integer', example: 1),
                        new OA\Property(property: 'CP1', type: 'float', example: 1),
                        new OA\Property(property: 'CP2', type: 'float', example: 1),
                        new OA\Property(property: 'CP3', type: 'float', example: 1),
                        new OA\Property(property: 'CP4', type: 'float', example: 1),
                        new OA\Property(property: 'CC1', type: 'float', example: 1),
                        new OA\Property(property: 'CC2', type: 'float', example: 1),
                        new OA\Property(property: 'CC3', type: 'float', example: 1),
                        new OA\Property(property: 'CC4', type: 'float', example: 1),
                        new OA\Property(property: 'observation', type: 'string', example: 'travail acceptable'),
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
                        new OA\Property(property: 'personnel', type: 'integer', example: 1),
                        new OA\Property(property: 'annee', type: 'integer', example: 1),
                        new OA\Property(property: 'mois', type: 'integer', example: 1),
                        new OA\Property(property: 'CP1', type: 'float', example: 1),
                        new OA\Property(property: 'CP2', type: 'float', example: 1),
                        new OA\Property(property: 'CP3', type: 'float', example: 1),
                        new OA\Property(property: 'CP4', type: 'float', example: 1),
                        new OA\Property(property: 'CC1', type: 'float', example: 1),
                        new OA\Property(property: 'CC2', type: 'float', example: 1),
                        new OA\Property(property: 'CC3', type: 'float', example: 1),
                        new OA\Property(property: 'CC4', type: 'float', example: 1),
                        new OA\Property(property: 'observation', type: 'string', example: 'travail acceptable'),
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
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostEvalMensuel');

        // Récupérer les données
        // $data = json_decode($request->getContent(), true);
        $data = array_merge($request->request->all(), $request->files->all()); // ou $data = $request->request->all();

        // Vérification que les notes (si fournies) sont entre 0 et 4
        $notesFields = ['CP1', 'CP2', 'CP3', 'CP4', 'CC1', 'CC2', 'CC3', 'CC4'];
        foreach ($notesFields as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null && $data[$field] !== '') {
                if (!is_numeric($data[$field]) || $data[$field] < 0 || $data[$field] > 4) {
                    return $this->json([
                        'code' => 400,
                        'message' => "La valeur du champ '$field' doit être un nombre entre 0 et 4."
                    ], 400);
                }
            }
        }

        // Vérifier si les données des champs sont valide.
        $this->functionService->validate($data);

        // Exclure les champs non modifiables
        $data = $this->functionService->excludeFields($data, ['createdAt', 'updatedAt']);

        // Poster l'entité avec les données reçues
        try {
            $entity = new EvalMensuel();
            
            if (isset($data['personnel'])) {
                $data['personnel'] = $this->userRepository->find($data['personnel']);
            }
            $data = $this->crudService->postEntity($entity, $data);
        } catch (\Exception $e) {
            return $this->json(['code' => 500, 'message' => $e->getMessage()], 500);
        }

        // Retourner la réponse JSON
        return $this->json($data, 201, [], ['groups' => 'Get:EvalMensuel']);
    }
}