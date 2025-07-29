<?php

namespace App\Entity\Projet;

use App\Repository\Projet\TypePrestationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: TypePrestationRepository::class)]
#[ORM\Table(name: '`type_prestation`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_TACHE', columns: ['search'])]
class TypePrestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:TypePrestation', 'Get:TypePrestation', 'GetCollection:LogAction', 'GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 250, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 250)]
    #[Groups(['GetCollection:TypePrestation', 'Get:TypePrestation', 'GetCollection:LogAction', 'GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $name = null;

    #[ORM\Column(name: '`description`', type: 'string', length: 300, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:TypePrestation', 'Get:TypePrestation', 'GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $description = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:TypePrestation'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    // /**
    //  * @var Collection<int, Indicateur>
    //  */
    // #[ORM\OneToMany(targetEntity: Indicateur::class, mappedBy: 'TypePrestation', orphanRemoval: true)]
    // private Collection $indicateurs;

    // /**
    //  * @var Collection<int, Projet>
    //  */
    // #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'typePrestation')]
    // private Collection $projets;

    // public function __construct()
    // {
    //     $this->indicateurs = new ArrayCollection();
    //     $this->projets = new ArrayCollection();
    // }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        $this->updateSearchField();

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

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
        $this->search = $this->name;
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

    // /**
    //  * @return Collection<int, Indicateur>
    //  */
    // public function getIndicateurs(): Collection
    // {
    //     return $this->indicateurs;
    // }

    // public function addIndicateur(Indicateur $indicateur): static
    // {
    //     if (!$this->indicateurs->contains($indicateur)) {
    //         $this->indicateurs->add($indicateur);
    //         $indicateur->setTypePrestation($this);
    //     }

    //     return $this;
    // }

    // public function removeIndicateur(Indicateur $indicateur): static
    // {
    //     if ($this->indicateurs->removeElement($indicateur)) {
    //         // set the owning side to null (unless already changed)
    //         if ($indicateur->getTypePrestation() === $this) {
    //             $indicateur->setTypePrestation(null);
    //         }
    //     }

    //     return $this;
    // }

    // /**
    //  * @return Collection<int, Projet>
    //  */
    // public function getProjets(): Collection
    // {
    //     return $this->projets;
    // }

    // public function addProjet(Projet $projet): static
    // {
    //     if (!$this->projets->contains($projet)) {
    //         $this->projets->add($projet);
    //         $projet->setTypePrestation($this);
    //     }

    //     return $this;
    // }

    // public function removeProjet(Projet $projet): static
    // {
    //     if ($this->projets->removeElement($projet)) {
    //         // set the owning side to null (unless already changed)
    //         if ($projet->getTypePrestation() === $this) {
    //             $projet->setTypePrestation(null);
    //         }
    //     }

    //     return $this;
    // }
}
