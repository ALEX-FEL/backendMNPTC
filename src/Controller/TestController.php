<?php
namespace App\Controller;

use App\Entity\Acct\Compte;
use App\Repository\Acct\CompteRepository;
use App\Repository\Core\UserRepository;
use App\Service\Core\CrudService;
use App\Service\Core\AccessCheckerService;
use App\Service\Core\FunctionService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class TestController extends AbstractController
{

    public function __construct(
        private CompteRepository $CompteRepository,
        private FunctionService $functionService,
    ) {
    }

    #[Route('test', name: 'app_test')]
    public function data(Request $request): Response
    {

        // $data = $this->functionService->convertToDateTimeImmutable("2024-11-09");

        // dd($data);
        $data = $this->CompteRepository->findAllData($request, ['search']);

        dd($data);

        // Retourner la réponse JSON
        return $this->json(['code' => 204, 'message' => 'Delete successfully.'], 204);
    }
}