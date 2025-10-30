<?php

namespace App\Controller\Core\Courrier;

use App\Repository\Cour\TransmissionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class AccuseReceptionController extends AbstractController
{
    #[Route('/api/courrier/{id}/accuse', name: 'accuse_reception', methods: ['POST'])]
    public function accuseReception(
        int $id,
        TransmissionRepository $transmissionRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $transmission = $transmissionRepository->find($id);

        if (!$transmission) {
            return $this->json(['error' => 'Transmission introuvable'], 404);
        }

        // Mise à jour des statuts
        $transmission->setStatutDestinataire('Lu');
        $transmission->setStatutExpediteur('Reçu');
        $transmission->setIsAccuse(true);

        $em->persist($transmission);
        $em->flush();

        return $this->json([
            'message' => 'Accusé de réception enregistré avec succès',
            'statut_expediteur' => $transmission->getStatutExpediteur(),
            'statut_destinataire' => $transmission->getStatutDestinataire(),
        ]);
    }
}
