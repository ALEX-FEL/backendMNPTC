<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\RoleRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: RoleRepository::class)]
#[ORM\Table(name: '`core_poste`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['name'], errorPath: 'name', message: 'There is already a role with that name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_ROLE', fields: ['name'])]
#[ORM\Index(name: 'IDX_SEARCH_ROLE', columns: ['search'])]
class Role
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Role', 'Get:Role', 'GetCollection:LogAction', 'GetCollection:UserRole', 'Get:UserRole', 'GetCollection:User', 'Get:User'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_poste`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Role', 'Get:Role', 'GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:LogAction', 'GetCollection:UserRole', 'Get:UserRole', 'GetCollection:User', 'Get:User'])]
    private ?string $name = null;

    #[ORM\Column(name: '`statut`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Role', 'Get:Role', 'GetCollection:LogAction'])]
    private ?string $statut = null;

    #[ORM\Column(name: '`description`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Role', 'Get:Role', 'GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:UserRole', 'Get:UserRole', 'GetCollection:User', 'Get:User'])]
    private ?string $description = null;

    #[ORM\Column(name: '`actif`', type: 'boolean', options: ["default" => true], nullable: false)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private ?bool $isActif = true;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Role'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 510, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, RoleAccess>
     */
    #[ORM\OneToMany(targetEntity: RoleAccess::class, mappedBy: 'role', orphanRemoval: true)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private Collection $RoleAccess;

    /**
     * @var Collection<int, UserRole>
     */
    #[ORM\OneToMany(targetEntity: UserRole::class, mappedBy: 'role', orphanRemoval: true)]
    private Collection $userRoles;

    #[ORM\ManyToOne(targetEntity: Departement::class, inversedBy: 'role')]
    #[ORM\JoinColumn(name: '`departement`', referencedColumnName: '`id_unite`', nullable: true)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private ?Departement $IdDepartement = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'roles')]
    #[ORM\JoinColumn(name: '`posteSup`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Role', 'Get:Role'])]
    private ?self $posteSup = null;

    /**
     * @var Collection<int, self> 
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'posteSup')]
    private Collection $roles;

    public function __construct()
    {
        $this->RoleAccess = new ArrayCollection();
        $this->userRoles = new ArrayCollection();
        $this->roles = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;
        $this->updateSearchField();
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;
        $this->updateSearchField();

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        $this->updateSearchField();
        return $this;
    }

    public function isActif(): ?bool
    {
        return $this->isActif;
    }

    public function setActif(bool $isActif): static
    {
        $this->isActif = $isActif;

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
     * Met à jour le champ `search` en combinant `name` et `description`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->name . ' <br/> ' . ($this->description ?? '') . ' <br/> ' . ($this->statut ?? '');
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
     * @return Collection<int, RoleAccess>
     */
    public function getRoleAccesses(): Collection
    {
        return $this->RoleAccess;
    }

    public function addRoleAccess(RoleAccess $roleAccess): static
    {
        if (!$this->RoleAccess->contains($roleAccess)) {
            $this->RoleAccess->add($roleAccess);
            $roleAccess->setRole($this);
        }

        return $this;
    }

    public function removeRoleAccess(RoleAccess $roleAccess): static
    {
        if ($this->RoleAccess->removeElement($roleAccess)) {
            // set the owning side to null (unless already changed)
            if ($roleAccess->getRole() === $this) {
                $roleAccess->setRole(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, UserRole>
     */
    public function getUserRoles(): Collection
    {
        return $this->userRoles;
    }

    public function addUserRole(UserRole $userRole): static
    {
        if (!$this->userRoles->contains($userRole)) {
            $this->userRoles->add($userRole);
            $userRole->setRole($this);
        }

        return $this;
    }

    public function removeUserRole(UserRole $userRole): static
    {
        if ($this->userRoles->removeElement($userRole)) {
            // set the owning side to null (unless already changed)
            if ($userRole->getRole() === $this) {
                $userRole->setRole(null);
            }
        }

        return $this;
    }

    public function getIdDepartement(): ?Departement
    {
        return $this->IdDepartement;
    }

    public function setIdDepartement(?Departement $IdDepartement): static
    {
        $this->IdDepartement = $IdDepartement;

        return $this;
    }

    public function getPosteSup(): ?self
    {
        return $this->posteSup;
    }

    public function setPosteSup(?self $posteSup): static
    {
        $this->posteSup = $posteSup;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getRoles(): Collection
    {
        return $this->roles;
    }

    public function addRole(self $role): static
    {
        if (!$this->roles->contains($role)) {
            $this->roles->add($role);
            $role->setPosteSup($this);
        }

        return $this;
    }

    public function removeRole(self $role): static
    {
        if ($this->roles->removeElement($role)) {
            // set the owning side to null (unless already changed)
            if ($role->getPosteSup() === $this) {
                $role->setPosteSup(null);
            }
        }

        return $this;
    }
}