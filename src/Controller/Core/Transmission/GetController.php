<?php

namespace App\Controller\Core\Transmission;

use App\Repository\Cour\TransmissionRepository;
use App\Service\Core\AccessCheckerService;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[OA\Tag(name: "Transmission")]
class GetController extends AbstractController
{
    public function __construct(
        private TransmissionRepository $transmissionRepository,
        private AccessCheckerService $accessChecker,
    ) {}

    #[Route('/core/transmission/{id}', name: 'app_core_transmission_get', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[OA\Get(
        path: '/core/transmission/{id}',
        summary: 'Récupérer une transmission par son ID',
        tags: ['Transmission'],
        description: "Retourne les détails complets d'une transmission, incluant les informations du courrier.",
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
            new OA\Response(response: 200, description: 'Transmission récupérée avec succès.'),
            new OA\Response(response: 404, description: 'Transmission non trouvée.'),
            new OA\Response(response: 401, description: 'Accès non autorisé.')
        ]
    )]
    public function show(int $id): Response
    {
        $this->accessChecker->checker($this->getUser(), $this->isGranted('ROLE_USER'), 'GetTransmission');

        $transmission = $this->transmissionRepository->find($id);

        if (!$transmission) {
            return $this->json(['code' => 404, 'message' => 'Transmission non trouvée.'], 404);
        }

        $responseData = [
            'id' => $transmission->getId(),
            'courrier' => [
                'id' => $transmission->getIdCourrier()->getId(),
                'numero' => $transmission->getIdCourrier()->getNumero(),
                'reference' => $transmission->getIdCourrier()->getReference(),
                'objet' => $transmission->getIdCourrier()->getObjet(),
                'commentaire' => $transmission->getIdCourrier()->getCommentaire(),
                'dateArrivee' => $transmission->getIdCourrier()->getDateArrivee()?->format('Y-m-d'),
                'dateEnregistrement' => $transmission->getIdCourrier()->getDateEnregistrement()?->format('Y-m-d H:i:s'),
                'typeCourrier' => [
                    'id' => $transmission->getIdCourrier()->getTypeCourrier()?->getId(),
                    'nom' => $transmission->getIdCourrier()->getTypeCourrier()?->getNom(),
                ],
                'provenance' => [
                    'id' => $transmission->getIdCourrier()->getIdProvenance()?->getId(),
                    'nom' => $transmission->getIdCourrier()->getIdProvenance()?->getNom(),
                    'email' => $transmission->getIdCourrier()->getIdProvenance()?->getEmail(),
                    'telephone' => $transmission->getIdCourrier()->getIdProvenance()?->getTelephone(),
                ],
                'priorite' => $transmission->getIdCourrier()->getPriorite(),
                'statut' => $transmission->getIdCourrier()->getStatut(),
                'isConfidentiel' => $transmission->getIdCourrier()->isConfidentiel(),
            ],
            'serviceDestinataire' => [
                'id' => $transmission->getIdServiceDestinataire()?->getId(),
                'nom' => $transmission->getIdServiceDestinataire()?->getNom(),
                'sigle' => $transmission->getIdServiceDestinataire()?->getSigle(),
            ],
            'emetteur' => [
                'id' => $transmission->getIdEmetteur()?->getId(),
                'username' => $transmission->getIdEmetteur()?->getUsername(),
                'fullName' => $transmission->getIdEmetteur()?->getFullName(),
                'email' => $transmission->getIdEmetteur()?->getEmail(),
                'service' => $transmission->getIdEmetteur()?->getIdService()?->getNom(),
            ],
            'structuresCopie' => $transmission->getStructuresCopie(),
            'dateInstruction' => $transmission->getDateInstruction()?->format('Y-m-d H:i:s'),
            'instruction' => $transmission->getInstruction(),
            'delaiTraitement' => $transmission->getDelaiTraitement(),
            'typeTransfert' => $transmission->getTypeTransfert(),
            'accuseReception' => $transmission->isAccuseReception(),
            'statut' => $transmission->getStatut(),
            'createdAt' => $transmission->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $transmission->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];

        return $this->json($responseData, 200);
    }
}