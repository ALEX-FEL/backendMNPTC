<?php

namespace App\Entity\Projet;

use App\Repository\Projet\DocumentTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DocumentTypeRepository::class)]
#[ORM\Table(name: '`document_type`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_DOCUMENT_TYPE', columns: ['search'])]

class DocumentType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:DocumentType', 'Get:DocumentType', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_document`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:DocumentType', 'Get:DocumentType', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:LogAction'])]
    private ?string $nomDocument = null;

    #[ORM\ManyToOne(targetEntity: CategorieDocument::class, inversedBy: 'documentTypes')]
    #[ORM\JoinColumn(name: '`categorie`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:DocumentType', 'Get:DocumentType', 'GetCollection:LogAction'])]
    private ?CategorieDocument $categorie = null;

    #[ORM\Column(name: '`pj`', type: 'string', length: 100, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:DocumentType', 'Get:DocumentType', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:LogAction'])]
    private ?string $pieceJointe = null;

    #[ORM\Column(name: '`commentaire`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:DocumentType', 'Get:DocumentType', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Actualite'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'documentType')]
    private Collection $taches;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomDocument(): ?string
    {
        return $this->nomDocument;
    }

    public function setNomDocument(string $nomDocument): static
    {
        $this->nomDocument = $nomDocument;

        return $this;
    }

    public function getCategorie(): ?CategorieDocument
    {
        return $this->categorie;
    }

    public function setCategorie(?CategorieDocument $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getPieceJointe(): ?string
    {
        return $this->pieceJointe;
    }

    public function setPieceJointe(?string $pieceJointe): static
    {
        $this->pieceJointe = $pieceJointe;

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    public function isDelete(): ?bool
    {
        return $this->isDelete;
    }

    public function getDelete(): ?bool
    {
        return $this->isDelete;
    }

    public function setDelete(?bool $isDelete): static
    {
        $this->isDelete = $isDelete;

        return $this;
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateTimestamps()
    {
        if ($this->getCreatedAt() === null) {
            $this->setCreatedAt(new \DateTimeImmutable);
        }

        $this->setUpdatedAt(new \DateTimeImmutable);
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

    /**
     * Met à jour le champ `search` en combinant `username`, `email`, ..., et `about`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->nomDocument;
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
     * @return Collection<int, Tache>
     */
    public function getProjets(): Collection
    {
        return $this->taches;
    }

    public function addProjet(Tache $tache): static
    {
        if (!$this->taches->contains($tache)) {
            $this->taches->add($tache);
            $tache->setDocumentType($this);
        }

        return $this;
    }

    public function removeProjet(Tache $tache): static
    {
        if ($this->taches->removeElement($tache)) {
            // set the owning side to null (unless already changed)
            if ($tache->getDocumentType() === $this) {
                $tache->setDocumentType(null);
            }
        }

        return $this;
    }
}
