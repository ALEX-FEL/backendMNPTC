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

    #[ORM\ManyToOne(targetEntity: 'Role', inversedBy: 'roleAccesses')]
    #[ORM\JoinColumn(name: '`core_role_id`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?Role $role = null;

    #[ORM\ManyToOne(targetEntity: 'Access', inversedBy: 'roleAccesses')]
    #[ORM\JoinColumn(name: '`core_access_id`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?Access $access = null;

    // #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    // #[Groups(['Get:RoleAccess'])]
    // private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:RoleAccess', 'Get:RoleAccess'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __toString(): string
    {
        return (string) $this->getRoleAccess();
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

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateTimestamps()
    {
        if ($this->getCreatedAt() === null)
        {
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

    // public function isDelete(): ?bool
    // {
    //     return $this->isDelete;
    // }

    // public function getDelete(): ?bool
    // {
    //     return $this->isDelete;
    // }

    // public function setDelete(?bool $isDelete): static
    // {
    //     $this->isDelete = $isDelete;

    //     return $this;
    // }
}
