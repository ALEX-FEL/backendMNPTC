<?php

namespace App\Entity\Core;

use App\Entity\Cour\Courrier;
use App\Repository\Core\TypeCourrierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TypeCourrierRepository::class)]
#[ORM\Table(name: 'core_type_courrier')]
#[ORM\HasLifecycleCallbacks]
class TypeCourrier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER, nullable: false)]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?int $id = null;

    #[ORM\Column(name: 'nom', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?string $nom = null;

    #[ORM\Column(name: 'type', type: Types::STRING, length: 255, nullable: true)]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?string $type = null;

    #[ORM\ManyToOne(inversedBy: 'typeCourriers')]
    #[ORM\JoinColumn(name: 'id_categorie', referencedColumnName: 'id', onDelete: 'SET NULL')]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?CategorieCorrespondant $idCategorie = null;

    #[ORM\Column(name: 'is_delete', type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isDelete = false;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, nullable: false, options: ['default' => 'CURRENT_TIMESTAMP'])]
    #[Groups(['GetCollection:TypeCourrier', 'Get:TypeCourrier'])]
    private ?\DateTimeImmutable $updatedAt = null;

    
    #[ORM\Column(
        name: 'search',
        type: Types::TEXT,
        length: 1000,
        nullable: true
    )]
    private ?string $search = null;

    /**
     * @var Collection<int, Courrier>
     */
    #[ORM\OneToMany(targetEntity: Courrier::class, mappedBy: 'typeCourrier')]
    private Collection $courriers;

    public function __construct()
    {
        $this->courriers = new ArrayCollection();
    }

    // ──────────────── GETTERS / SETTERS ────────────────

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = trim($nom ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = trim($type ?? '');
        $this->updateSearchField();
        return $this;
    }

    public function getIdCategorie(): ?CategorieCorrespondant
    {
        return $this->idCategorie;
    }

    public function setIdCategorie(?CategorieCorrespondant $idCategorie): static
    {
        $this->idCategorie = $idCategorie;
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
            $this->nom,
            $this->type,
            $this->idCategorie?->getNom(),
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

    /**
     * @return Collection<int, Courrier>
     */
    public function getCourriers(): Collection
    {
        return $this->courriers;
    }

    public function addCourrier(Courrier $courrier): static
    {
        if (!$this->courriers->contains($courrier)) {
            $this->courriers->add($courrier);
            $courrier->setTypeCourrier($this);
        }

        return $this;
    }

    public function removeCourrier(Courrier $courrier): static
    {
        if ($this->courriers->removeElement($courrier)) {
            // set the owning side to null (unless already changed)
            if ($courrier->getTypeCourrier() === $this) {
                $courrier->setTypeCourrier(null);
            }
        }

        return $this;
    }
}
