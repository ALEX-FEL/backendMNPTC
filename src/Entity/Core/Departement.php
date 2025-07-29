<?php

namespace App\Entity\Core;

use App\Entity\Com\Courrier;
use App\Entity\Projet\GroupeTravail;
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
    #[Groups(['GetCollection:Departement', 'Get:Departement','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms','GetCollection:barbillard', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier', 'GetCollection:Role', 'Get:Role', 'Get:Poste', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_unite`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Departement','GetCollection:barbillard','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier',  'GetCollection:Role', 'Get:Role','Get:Departement', 'GetCollection:LogAction'])]
    private ?string $nameDepartement = null;

    #[ORM\Column(name: '`libelle`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Departement', 'Get:Departement', 'GetCollection:LogAction'])]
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

    /**
     * @var Collection<int, GroupeTravail>
     */
    #[ORM\OneToMany(targetEntity: GroupeTravail::class, mappedBy: 'departement')]
    private Collection $groupeTravails;

    /**
     * @var Collection<int, Courrier>
     */
    #[ORM\OneToMany(targetEntity: Courrier::class, mappedBy: 'unite')]
    private Collection $courriers;

    public function __construct()
    {
        $this->roles = new ArrayCollection();
        $this->groupeTravails = new ArrayCollection();
        $this->courriers = new ArrayCollection();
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

    /**
     * @return Collection<int, GroupeTravail>
     */
    public function getGroupeTravails(): Collection
    {
        return $this->groupeTravails;
    }

    public function addGroupeTravail(GroupeTravail $groupeTravail): static
    {
        if (!$this->groupeTravails->contains($groupeTravail)) {
            $this->groupeTravails->add($groupeTravail);
            $groupeTravail->setDepartement($this);
        }

        return $this;
    }

    public function removeGroupeTravail(GroupeTravail $groupeTravail): static
    {
        if ($this->groupeTravails->removeElement($groupeTravail)) {
            // set the owning side to null (unless already changed)
            if ($groupeTravail->getDepartement() === $this) {
                $groupeTravail->setDepartement(null);
            }
        }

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
            $courrier->setUnite($this);
        }

        return $this;
    }

    public function removeCourrier(Courrier $courrier): static
    {
        if ($this->courriers->removeElement($courrier)) {
            // set the owning side to null (unless already changed)
            if ($courrier->getUnite() === $this) {
                $courrier->setUnite(null);
            }
        }

        return $this;
    }
}
