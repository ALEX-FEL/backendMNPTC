<?php

namespace App\Entity\Cour;

use App\Entity\Core\Correspondant;
use App\Entity\Core\User;
use App\Repository\Cour\CourrierDepartRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CourrierDepartRepository::class)]
#[ORM\Table(name: 'cour_courrier_depart')]
#[ORM\HasLifecycleCallbacks]
class CourrierDepart
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'courrierDeparts')]
    #[ORM\JoinColumn(name: 'id_courrier', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?Courrier $idCourrier = null;

    #[ORM\Column(name: 'date_signature', type: Types::DATETIME_MUTABLE, nullable: true)]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?\DateTimeInterface $dateSignature = null;

    #[ORM\Column(name: 'type_courrier', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?string $typeCourrier = null;

    #[ORM\Column(name: 'commentaire', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(inversedBy: 'courrierDeparts')]
    #[ORM\JoinColumn(name: 'id_signataire', referencedColumnName: 'id', onDelete: 'SET NULL')]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?User $idSignataire = null;

    #[ORM\ManyToOne(inversedBy: 'courrierDeparts')]
    #[ORM\JoinColumn(name: 'id_destinataire', referencedColumnName: 'id', onDelete: 'SET NULL')]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?Correspondant $destinataire = null;

    #[ORM\Column(name: 'numero_reference', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?string $numeroReference = null;

    #[ORM\Column(name: 'is_delete', type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isDelete = false;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:CourrierDepart', 'Get:CourrierDepart'])]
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

    public function getDateSignature(): ?\DateTimeInterface
    {
        return $this->dateSignature;
    }

    public function setDateSignature(?\DateTimeInterface $dateSignature): static
    {
        $this->dateSignature = $dateSignature;
        return $this;
    }

    public function getTypeCourrier(): ?string
    {
        return $this->typeCourrier;
    }

    public function setTypeCourrier(?string $typeCourrier): static
    {
        $this->typeCourrier = trim($typeCourrier ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = trim($commentaire ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getIdSignataire(): ?User
    {
        return $this->idSignataire;
    }

    public function setIdSignataire(?User $idSignataire): static
    {
        $this->idSignataire = $idSignataire;
        return $this;
    }

    public function getDestinataire(): ?Correspondant
    {
        return $this->destinataire;
    }

    public function setDestinataire(?Correspondant $destinataire): static
    {
        $this->destinataire = $destinataire;
        return $this;
    }

    public function getNumeroReference(): ?string
    {
        return $this->numeroReference;
    }

    public function setNumeroReference(?string $numeroReference): static
    {
        $this->numeroReference = trim($numeroReference ?? '');
        $this->updateSearchField();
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
            $this->typeCourrier,
            $this->commentaire,
            $this->numeroReference,
            $this->destinataire?->getNom(),
            $this->idSignataire?->getLastname(),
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
