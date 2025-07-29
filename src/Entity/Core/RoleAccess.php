<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\RoleAccessRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: RoleAccessRepository::class)]
#[ORM\Table(name: '`core_role_accesses`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['role', 'access'], errorPath: 'role', message: 'There is already a role with this access.')]
#[ORM\Index(name: 'IDX_ROLE_ID_ROLE_ACCESS', columns: ['core_role_id'])]
#[ORM\Index(name: 'IDX_ACCESS_ID_ROLE_ACCESS', columns: ['core_access_id'])]
class RoleAccess
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: 'Role', inversedBy: 'RoleAccess')]
    #[ORM\JoinColumn(name: '`core_role_id`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?Role $role = null;

    #[ORM\ManyToOne(targetEntity: 'Access', inversedBy: 'RoleAccess')]
    #[ORM\JoinColumn(name: '`core_access_id`', referencedColumnName: '`id_page`', nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?Access $access = null;

    #[ORM\Column(name: '`Droit`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?bool $ajout = false;

    #[ORM\Column(name: '`edition`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?bool $edition = false;

    #[ORM\Column(name: '`suppression`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?bool $suppression = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?\DateTimeImmutable $updatedAt = null;


    public function __toString(): string
    {
        return ($this->getRole()?->getName() ?? 'Unknown Role') . ' - ' .
            ($this->getAccess()?->getName() ?? 'Unknown Access');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRoleAccess(): string
    {
        return $this->getRole()->getName() . ' - ' . $this->getAccess()->getName();
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(?Role $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getAccess(): ?Access
    {
        return $this->access;
    }

    public function setAccess(?Access $access): static
    {
        $this->access = $access;

        return $this;
    }

    public function getAjout(): ?bool
    {
        return $this->ajout;
    }

    public function setAjout(?bool $ajout): static
    {
        $this->ajout = $ajout;
        return $this;
    }

    public function getEdition(): ?bool
    {
        return $this->edition;
    }

    public function setEdition(?bool $edition): static
    {
        $this->edition = $edition;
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

    public function isSuppression(): ?bool
    {
        return $this->suppression;
    }

    public function setSuppression(bool $suppression): static
    {
        $this->suppression = $suppression;

        return $this;
    }
}
