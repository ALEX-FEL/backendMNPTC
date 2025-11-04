<?php

namespace App\Controller\Core\Courrier;

use App\Repository\Cour\TransmissionRepository;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "CourrierArrive")]
class AccuseReceptionController extends AbstractController
{
    #[Route('/core/courrier/{id}/accuse', name: 'accuse_reception', methods: ['POST'])]
    #[OA\Post(
        path: '/core/courrier/{id}/accuse',
        summary: 'Enregistrer un accusé de réception pour une transmission',
        description: 'Marque une transmission comme lue et enregistre l\'accusé de réception.',
        tags: ['CourrierArrive'],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID de la transmission',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Accusé de réception enregistré avec succès.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Accusé de réception enregistré avec succès'),
                        new OA\Property(property: 'statut', type: 'string', example: 'Lu'),
                        new OA\Property(property: 'accuse_reception', type: 'boolean', example: true),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Transmission introuvable.',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Transmission introuvable')
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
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
        $transmission->setStatut('Lu');
        $transmission->setAccuseReception(true);

        $em->persist($transmission);
        $em->flush();

        return $this->json([
            'message' => 'Accusé de réception enregistré avec succès',
            'statut' => $transmission->getStatut(),
            'accuse_reception' => $transmission->isAccuseReception(),
        ]);
    }
}
