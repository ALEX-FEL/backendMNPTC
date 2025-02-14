<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\DepartementRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;



#[ORM\Entity(repositoryClass: DepartementRepository::class)]
#[ORM\Table(name: '`rh_departement`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['nameDepartement'], errorPath: 'nameDepartement', message: 'There is already a role with that name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_DEPARTEMENT', fields: ['nameDepartement'])]
#[ORM\Index(name: 'IDX_SEARCH_DEPARTEMENT', columns: ['search'])]
class Departement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id_unite`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Departement', 'Get:Departement', 'Get:Poste'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_unite`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Departement', 'Get:Departement'])]
    private ?string $nameDepartement = null;

    #[ORM\Column(name: '`libelle`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Departement', 'Get:Departement'])]
    private ?string $libelleDepartement = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Departement', 'Get:Departement'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Departement', 'Get:Departement'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 510, nullable: true)]
    private ?string $search = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:Departement', 'Get:Departement'])]
    private ?bool $isDelete = false;

    /**
     * @var Collection<int, Role>
     */
    #[ORM\OneToMany(targetEntity: Role::class, mappedBy: 'idDepartement')]
    private Collection $roles;

    public function __construct()
    {
        $this->roles = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameDepartement(): ?string
    {
        return $this->nameDepartement;
    }

    public function setNameDepartement(?string $nameDepartement): static
    {
        $this->nameDepartement = $nameDepartement;
        $this->updateSearchField();
        return $this;
    }
    public function getLibelleDepartement(): ?string
    {
        return $this->libelleDepartement;
    }

    public function setLibelleDepartement(?string $libelleDepartement): static
    {
        $this->libelleDepartement = $libelleDepartement;
        $this->updateSearchField();
        return $this;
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
     * Met à jour le champ `search` en combinant `name` et `description`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->nameDepartement . ' <br/> ' . ($this->libelleDepartement ?? '');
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
     * @return Collection<int, Role>
     */
    public function getRole(): Collection
    {
        return $this->roles;
    }

    public function addRole(Role $role): static
    {
        if (!$this->roles->contains($role)) {
            $this->roles->add($role);
            $role->setIdDepartement($this);
        }

        return $this;
    }

    public function removeRole(Role $role): static
    {
        if ($this->roles->removeElement($role)) {
            // set the owning side to null (unless already changed)
            if ($role->getIdDepartement() === $this) {
                $role->setIdDepartement(null);
            }
        }

        return $this;
    }
}
