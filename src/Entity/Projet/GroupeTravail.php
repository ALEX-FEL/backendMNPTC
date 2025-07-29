<?php

namespace App\Entity\Projet;

use App\Entity\Core\Departement;
use App\Repository\Projet\GroupeTravailRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: GroupeTravailRepository::class)]
#[ORM\Table(name: '`projet_groupe`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_GROUPE', columns: ['search'])]
class GroupeTravail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','GetCollection:ListeTache', 'Get:ListeTache',  'GetCollection:GroupeTravail', 'GetCollection:LogAction', 'Get:GroupeTravail', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','GetCollection:ListeTache', 'Get:ListeTache',  'GetCollection:GroupeTravail', 'GetCollection:LogAction', 'Get:GroupeTravail', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?string $name = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache',  'GetCollection:GroupeTravail', 'GetCollection:LogAction', 'Get:GroupeTravail', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?array $membre = null;

    
    #[ORM\ManyToOne(targetEntity: Departement::class, inversedBy: 'groupeTravails')]
    #[ORM\JoinColumn(name: '`departement`', referencedColumnName: '`id_unite`', nullable: true)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache', 'GetCollection:LogAction', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?Departement $departement = null;

    #[ORM\Column(name: '`isAll`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache',  'GetCollection:GroupeTravail', 'Get:GroupeTravail'])]
    private ?bool $isAll = false;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:GroupeTravail'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:GroupeTravail', 'Get:GroupeTravail'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:GroupeTravail', 'Get:GroupeTravail'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'groupeTravail')]
    private Collection $projets;
    

    public function __construct()
    {
        $this->projets = new ArrayCollection();
    }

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

        return $this;
    }

    public function getMembre(): ?array
    {
        return $this->membre;
    }
 
    public function setMembre(mixed $membre): static
    {
        if ($membre === '' || $membre === 'null' || $membre === null) {
            if ($this->membre !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->membre = null;
            }
        } elseif ($membre == 0) {
            $this->membre = NULL;
        } elseif (!is_array($membre)) {
            $this->membre = [$membre];
        } else {
            $this->membre = $membre;
        }

        return $this;
    }



    public function getDepartement(): ?Departement
    {
        return $this->departement;
    }

    public function setDepartement(?Departement $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function getIsAll(): ?bool
    {
        return $this->isAll;
    }

    public function setAll(bool $isAll): static
    {
        $this->isAll = $isAll;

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
        $this->search =
            ($this->name ?? '') . ' <br/> ' .
            (is_array($this->membre) ? json_encode($this->membre) : ($this->membre ?? ''));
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
     * @return Collection<int, Projet>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setGroupeTravail($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getGroupeTravail() === $this) {
                $projet->setGroupeTravail(null);
            }
        }

        return $this;
    }


}
