<?php

namespace App\Entity\Cour;

use App\Entity\Core\Service;
use App\Entity\Core\User;
use App\Repository\Cour\ReponseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ReponseRepository::class)]
#[ORM\Table(name: 'cour_reponse')]
#[ORM\HasLifecycleCallbacks]
class Reponse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'reponses')]
    #[ORM\JoinColumn(name: 'id_courrier', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?Courrier $idCourrier = null;

    #[ORM\Column(name: 'type_reponse', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?string $typeReponse = null;

    #[ORM\Column(name: 'objet', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?string $objet = null;

    #[ORM\Column(name: 'commentaire_public', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?string $commentairePublic = null;

    #[ORM\ManyToOne(inversedBy: 'reponses')]
    #[ORM\JoinColumn(name: 'id_service_destinataire', referencedColumnName: 'id', onDelete: 'SET NULL')]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?Service $idServiceDestinataire = null;

    #[ORM\ManyToOne(inversedBy: 'reponses')]
    #[ORM\JoinColumn(name: 'id_redacteur', referencedColumnName: 'id', onDelete: 'SET NULL')]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?User $idRedacteur = null;

    #[ORM\Column(name: 'date_reponse', type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?\DateTimeInterface $dateReponse = null;

    #[ORM\Column(name: 'is_delete', type: Types::BOOLEAN, options: ['default' => false])]
    private bool $isDelete = false;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:Reponse', 'Get:Reponse'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: 'search', type: Types::STRING, length: 1000, nullable: true)]
    private ?string $search = null;

    // ──────────────── GETTERS / SETTERS ────────────────

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdCourrier(): ?Courrier
    {
        return $this->idCourrier;
    }

    public function setIdCourrier(?Courrier $idCourrier): static
    {
        $this->idCourrier = $idCourrier;
        return $this;
    }

    public function getTypeReponse(): ?string
    {
        return $this->typeReponse;
    }

    public function setTypeReponse(?string $typeReponse): static
    {
        $this->typeReponse = trim($typeReponse ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getObjet(): ?string
    {
        return $this->objet;
    }

    public function setObjet(?string $objet): static
    {
        $this->objet = trim($objet ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getCommentairePublic(): ?string
    {
        return $this->commentairePublic;
    }

    public function setCommentairePublic(?string $commentairePublic): static
    {
        $this->commentairePublic = trim($commentairePublic ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getIdServiceDestinataire(): ?Service
    {
        return $this->idServiceDestinataire;
    }

    public function setIdServiceDestinataire(?Service $idServiceDestinataire): static
    {
        $this->idServiceDestinataire = $idServiceDestinataire;
        return $this;
    }

    public function getIdRedacteur(): ?User
    {
        return $this->idRedacteur;
    }

    public function setIdRedacteur(?User $idRedacteur): static
    {
        $this->idRedacteur = $idRedacteur;
        return $this;
    }

    public function getDateReponse(): ?\DateTimeInterface
    {
        return $this->dateReponse;
    }

    public function setDateReponse(?\DateTimeInterface $dateReponse): static
    {
        $this->dateReponse = $dateReponse;
        return $this;
    }

    public function isDelete(): bool
    {
        return $this->isDelete;
    }

    public function setDelete(bool $isDelete): static
    {
        $this->isDelete = $isDelete;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateTimestamps(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = implode(' <br/> ', array_filter([
            $this->typeReponse,
            $this->objet,
            $this->commentairePublic,
            $this->idRedacteur?->getLastname(),
            $this->idServiceDestinataire?->getNom(),
        ]));
    }

    public function getSearch(): ?string
    {
        return $this->search;
    }

    public function setSearch(?string $search): static
    {
        $this->search = $search;
        return $this;
    }
}
