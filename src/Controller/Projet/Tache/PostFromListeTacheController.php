<?php

namespace App\Controller\Projet\Tache;

use App\Entity\Projet\Tache;
use App\Repository\Projet\ListeTacheRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Repository\Projet\LivrableRepository;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\FunctionService;
use App\Service\Core\AccessCheckerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Tache")]
class PostFromListeTacheController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private FunctionService $functionService,
        private AccessCheckerService $accessChecker,
        private EntityManagerInterface $entityManager,
        private LivrableRepository $livrableRepository,
        private ListeTacheRepository $listeTacheRepository,
        private TacheRepository $tacheRepository,
        private ProjetRepository $projetRepository,
    ) {}

    #[Route('/projet/tache/from_liste_tache', name: 'app_projet_tache_from_liste_tache_post', methods: ['POST'])]
    #[OA\Post(
        path: '/projet/tache/from_liste_tache',
        summary: 'Créer ou mettre à jour les tâches pour un livrable à partir d\'une liste de tâches.',
        tags: ['Tache'],
        description: "Créer ou mettre à jour les tâches pour un livrable à partir d'une liste de tâches.",
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'livrable', type: 'integer', example: 1),
                        new OA\Property(
                            property: 'listeTaches',
                            type: 'array',
                            items: new OA\Items(type: 'integer'),
                            example: [1, 2, 3]
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Tâches créées/mises à jour avec succès.'),
            new OA\Response(response: 400, description: 'Erreur dans la requête.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function data(Request $request): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'PostFromListeTache');

        $data = array_merge($request->request->all(), $request->files->all());

        $this->functionService->validate($data);

        if (empty($data['livrable'])) {
            return $this->json(['code' => 400, 'message' => 'Paramètre "livrable" manquant.'], 400);
        }

        $livrable = $this->livrableRepository->find($data['livrable']);
        if (!$livrable) {
            return $this->json(['code' => 400, 'message' => 'Livrable introuvable.'], 400);
        }

        $listeTacheIds = is_array($data['listeTaches'] ?? []) ? $data['listeTaches'] : explode(',', $data['listeTaches']);
        $listeTaches = count($listeTacheIds) > 0 ? $this->listeTacheRepository->findBy(['id' => $listeTacheIds]) : [];

        $tachesExistantes = $this->tacheRepository->findBy([
            'livrable' => $livrable,
            'isDelete' => false, 
        ]);

        // => On stocke par id de ListeTache
        $listeTacheExistantes = [];
        foreach ($tachesExistantes as $tacheExistante) {
            if ($tacheExistante->getListeTache()) {
                $listeTacheExistantes[$tacheExistante->getListeTache()->getId()] = $tacheExistante;
            }
        }

        if (empty($listeTaches)) {
            // Si aucune liste de tâches fournie, on supprime toutes les tâches existantes qui proviennent d'une liste
            foreach ($tachesExistantes as $tacheExistante) {
                if ($tacheExistante->getListeTache()) {
                    $tacheExistante->setIsDelete(true);
                }
            }

            $this->entityManager->flush();
            return $this->json(['code' => 201, 'message' => 'Toutes les tâches issues des listes ont été supprimées.'], 201);
        }

        foreach ($listeTaches as $listeTache) {
            $idListeTache = $listeTache->getId();

            if (isset($listeTacheExistantes[$idListeTache])) {
                // Déjà existante => On la garde
                unset($listeTacheExistantes[$idListeTache]);
            } else {
                // Pas existante => On la crée
              
                $tache = new Tache();
                $tache->setNomTache($listeTache->getNomTache());
                $tache->setResponsable($listeTache->getResponsable());
                $tache->setLivrable($livrable);  
                if (isset($idListeTache)) {
                    $tache->setListeTache($this->listeTacheRepository->find($idListeTache)); // Ici on lie la ListeTache
                }
                $projet = $this->livrableRepository->findProjet($livrable->getId());
                if ($projet) {
                    $tache->setProjet($this->projetRepository->find($projet));
                }
                $tache->setDelete(false);
                $this->entityManager->persist($tache);
            }
        }

        // Toutes les tâches restantes dans $listeTacheExistantes doivent être supprimées
        foreach ($listeTacheExistantes as $tacheASupprimer) {
            $tacheASupprimer->setDelete(true);
        }

        $this->entityManager->flush();

        return $this->json(['code' => 201, 'message' => 'Tâches mises à jour avec succès.'], 201);
    }

}
