<?php

namespace App\Controller\Core\Parametre;

use App\Repository\Core\ServiceRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Core\CorrespondantRepository;
use App\Repository\Core\CategorieCorrespondantRepository;
use App\Repository\Core\TypeCourrierRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/core/list')]
#[OA\Tag(name: "Paramètres - Listes Sélecteurs")]
class ListController extends AbstractController
{
    public function __construct(
        private AccessCheckerService $accessChecker
    ) {}

    // 🔹 Liste des services
    #[Route('/service', name: 'app_core_list_service', methods: ['GET'])]
    #[OA\Get(
        path: '/core/list/service',
        summary: 'Liste des services actifs',
        description: 'Retourne tous les services actifs et non supprimés pour affichage dans un sélecteur.',
        security: [["bearerAuth" => []]],
        tags: ['Paramètres - Listes Sélecteurs'],
        responses: [
            new OA\Response(response: 200, description: 'OK')
        ]
    )]
    public function listService(ServiceRepository $repo): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ListService');

        $services = $repo->createQueryBuilder('s')
            ->where('s.isDelete = false')
            ->andWhere('s.isActive = true')
            ->orderBy('s.nom', 'ASC')
            ->getQuery()->getResult();

        $data = array_map(fn($s) => [
            'id' => $s->getId(),
            'nom' => $s->getNom(),
            'libelle' => $s->getSigle() ?? $s->getNom(),
        ], $services);

        return $this->json($data);
    }

    // 🔹 Liste des correspondants
    #[Route('/correspondant', name: 'app_core_list_correspondant', methods: ['GET'])]
    #[OA\Get(
        path: '/core/list/correspondant',
        summary: 'Liste des correspondants',
        description: 'Retourne tous les correspondants, avec possibilité de filtrer par catégorie.',
        security: [["bearerAuth" => []]],
        tags: ['Paramètres - Listes Sélecteurs'],
        parameters: [
            new OA\Parameter(name: 'categorie', in: 'query', required: false, description: 'ID de la catégorie à filtrer.', schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK')
        ]
    )]
    public function listCorrespondant(Request $request, CorrespondantRepository $repo): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ListCorrespondant');

        $categorie = $request->query->get('categorie');
        $qb = $repo->createQueryBuilder('c')
            ->leftJoin('c.idCategorie', 'cat')
            ->addSelect('cat')
            ->where('c.isDelete = false');

        if ($categorie) {
            $qb->andWhere('cat.id = :cat')
               ->setParameter('cat', $categorie);
        }

        $correspondants = $qb->orderBy('c.nom', 'ASC')->getQuery()->getResult();

        $data = array_map(fn($c) => [
            'id' => $c->getId(),
            'nom' => $c->getNom(),
            'libelle' => $c->getNom(),
            'categorie' => $c->getIdCategorie()?->getNom(),
        ], $correspondants);

        return $this->json($data);
    }

    // 🔹 Liste des catégories
    #[Route('/categorie', name: 'app_core_list_categorie', methods: ['GET'])]
    #[OA\Get(
        path: '/core/list/categorie',
        summary: 'Liste des catégories de correspondants',
        description: 'Retourne toutes les catégories de correspondants disponibles.',
        security: [["bearerAuth" => []]],
        tags: ['Paramètres - Listes Sélecteurs'],
        responses: [
            new OA\Response(response: 200, description: 'OK')
        ]
    )]
    public function listCategorie(CategorieCorrespondantRepository $repo): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ListCategorie');

        $categories = $repo->createQueryBuilder('c')
            ->where('c.isDelete = false')
            ->orderBy('c.nom', 'ASC')
            ->getQuery()->getResult();

        $data = array_map(fn($c) => [
            'id' => $c->getId(),
            'nom' => $c->getNom(),
            'libelle' => $c->getNom(),
        ], $categories);

        return $this->json($data);
    }

    // 🔹 Liste des types de courrier
    #[Route('/type-courrier', name: 'app_core_list_type_courrier', methods: ['GET'])]
    #[OA\Get(
        path: '/core/list/type-courrier',
        summary: 'Liste des types de courrier',
        description: 'Retourne tous les types de courrier, avec possibilité de filtrer par catégorie ou par type (entrant, sortant, interne...).',
        security: [["bearerAuth" => []]],
        tags: ['Paramètres - Listes Sélecteurs'],
        parameters: [
            new OA\Parameter(name: 'categorie', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'type', in: 'query', required: false, schema: new OA\Schema(type: 'string'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK')
        ]
    )]
    public function listTypeCourrier(Request $request, TypeCourrierRepository $repo): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ListTypeCourrier');

        $categorie = $request->query->get('categorie');
        $type = $request->query->get('type');

        $qb = $repo->createQueryBuilder('t')
            ->leftJoin('t.idCategorie', 'cat')
            ->addSelect('cat')
            ->where('t.isDelete = false');

        if ($categorie) {
            $qb->andWhere('cat.id = :cat')->setParameter('cat', $categorie);
        }
        if ($type) {
            $qb->andWhere('t.type = :type')->setParameter('type', $type);
        }

        $types = $qb->orderBy('t.nom', 'ASC')->getQuery()->getResult();

        $data = array_map(fn($t) => [
            'id' => $t->getId(),
            'nom' => $t->getNom(),
            'type' => $t->getType(),
            'categorie' => $t->getIdCategorie()?->getNom(),
        ], $types);

        return $this->json($data);
    }

    // 🔹 Liste des utilisateurs
    #[Route('/user', name: 'app_core_list_user', methods: ['GET'])]
    #[OA\Get(
        path: '/core/list/user',
        summary: 'Liste des utilisateurs actifs',
        description: 'Retourne la liste des utilisateurs actifs et non supprimés.',
        security: [["bearerAuth" => []]],
        tags: ['Paramètres - Listes Sélecteurs'],
        responses: [
            new OA\Response(response: 200, description: 'OK')
        ]
    )]
    public function listUser(UserRepository $repo): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'ListUser');

        $users = $repo->createQueryBuilder('u')
            ->where('u.isDelete = false')
            ->andWhere('u.isActive = true')
            ->orderBy('u.firstName', 'ASC')
            ->getQuery()->getResult();

        $data = array_map(fn($u) => [
            'id' => $u->getId(),
            'nom' => $u->getFullName(),
        ], $users);

        return $this->json($data);
    }
}
