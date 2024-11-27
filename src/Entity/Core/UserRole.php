<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\UserRoleRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: UserRoleRepository::class)]
#[ORM\Table(name: '`core_user_roles`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['user', 'role'], errorPath: 'user', message: 'There is already a user with this role.')]
#[ORM\Index(name: 'IDX_USER_ID_USER_ROLE', columns: ['core_user_id'])]
#[ORM\Index(name: 'IDX_ROLE_ID_USER_ROLE', columns: ['core_role_id'])]
class UserRole
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:UserRole', 'Get:UserRole'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: 'User', inversedBy: 'userRoles')]
    #[ORM\JoinColumn(name: '`core_user_id`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:UserRole', 'Get:UserRole'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: 'Role', inversedBy: 'userRoles')]
    #[ORM\JoinColumn(name: '`core_role_id`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:UserRole', 'Get:UserRole'])]
    private ?Role $role = null;

    // #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    // #[Groups(['Get:UserRole'])]
    // private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:UserRole', 'Get:UserRole'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:UserRole', 'Get:UserRole'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __toString(): string
    {
        return (string) $this->getUserRole();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserRole(): string
    {
        return $this->getUser()->getUsername() . ' - ' . $this->getRole()->getName();
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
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
