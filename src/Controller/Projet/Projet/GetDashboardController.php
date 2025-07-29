<?php

namespace App\Controller\Projet\Projet;

use App\Entity\Projet\Projet;
use App\Repository\Acct\EngagementRepository;
use App\Repository\Core\LogActionRepository;
use App\Repository\Core\UserRepository;
use App\Repository\Projet\ProjetRepository;
use App\Repository\Projet\TacheRepository;
use App\Service\Core\LogService;
use OpenApi\Attributes as OA;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Projet")]
class GetDashboardController extends AbstractController
{
    public function __construct(
        private CrudService $crudService,
        private AccessCheckerService $accessChecker,
        private ProjetRepository $ProjetRepository,
        private UserRepository $userRepository,
        private TacheRepository $tacheRepository,
        private EngagementRepository $engagementRepository,
        private LogActionRepository $logActionRepository,
        private LogService $logService // ✔ Injection correcte
    ) {
    }
    

    #[Route('/projet/dashboard', name: 'app_projet_projet_dashboard', methods: ['GET'])]
    #[OA\Get(
        path: '/projet/dashboard',
        summary: 'Retrieves All projet data for the dashboard.',
        tags: ['Projet'],
        description: "Retrieves several blocks of projet data (programmation de paiements, créance, chiffre d'affaire, etc.)",
        security: [["bearerAuth" => []]], // Ajout de l'autorisation ici
        
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'programationPaiement', type: 'array'),
                        new OA\Property(property: 'creance', type: 'array'),
                        new OA\Property(property: 'chiffreAffaireMensuel', type: 'array'),
                        new OA\Property(property: 'dureesPrevisionnellesProjets', type: 'array'),
                        new OA\Property(property: 'statistiquesProjetsAnnuels', type: 'array')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Error 404: Not Found.'),
            new OA\Response(response: 401, description: 'Error 401: Unauthorized access.')
        ]
    )]
    public function data(Request $request): Response
    {
        // Vérification des droits d'accès
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_ADMIN'), 'GetCollectionProjet');

        // Récupération des différents blocs de données
        $programationPaiement = $this->engagementRepository->getProgrammationPaiements();
        $creance = $this->engagementRepository->getCreance();
        $marge = $this->engagementRepository->getMarge();
        $MontantProjet = $this->ProjetRepository->findmontantProjet();
        $chiffreAffaireMensuel = $this->engagementRepository->getChiffreAffaireMensuel();
        $dureesPrevisionnellesProjets = $this->ProjetRepository->getDureesPrevisionnellesProjetsDeLAnnee();
        $statistiquesProjetsAnnuels = $this->ProjetRepository->getStatistiquesProjetsAnnuels();
        $ration = $this->engagementRepository->findTauxCout();
        // $activity = $this->logService->getRecentLogs(5);;
        $taches = $this->tacheRepository->findAllTachefordashboard($this->getUser()->getId());
        
        // Structuration des données à renvoyer
        return $this->json([
            'programationPaiement' => $programationPaiement, // Bloc des programmations de paiements
            'creance' => $creance, // Bloc des créances
            'marge' => $marge,
            'MontantProjet' => $MontantProjet,
            'chiffreAffaireMensuel' => $chiffreAffaireMensuel, // Bloc du chiffre d'affaires mensuel
            'dureesPrevisionnellesProjets' => $dureesPrevisionnellesProjets, // Bloc des durées prévisionnelles des projets
            'statistiquesProjetsAnnuels' => $statistiquesProjetsAnnuels, // Bloc des statistiques des projets annuels
            // 'activity' => $responseItems,
            'taches' => $taches,
            'ration' => $ration,
        ], 200);
    }
}
