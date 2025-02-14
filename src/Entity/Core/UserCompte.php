<?php

namespace App\Entity\Core;

use App\Entity\Acct\Compte;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\UserCompteRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserCompteRepository::class)]
#[ORM\Table(name: '`user_tier`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['id_user', 'Numcpt'], errorPath: 'role', message: 'There is already a User with this ACCOUNT.')]
#[ORM\Index(name: 'IDX_USER_ID_USER_COMPTE', columns: ['id_user'])]
#[ORM\Index(name: 'IDX_COMPTE_ID_USER_COMPTE', columns: ['Numcpt'])]
class UserCompte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:UserCompte', 'Get:UserCompte'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: 'User', inversedBy: 'userComptes')]
    #[ORM\JoinColumn(name: '`id_user`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:UserCompte', 'Get:UserCompte'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Compte::class, inversedBy: 'userComptes')]
    #[ORM\JoinColumn(name: '`Numcpt`', referencedColumnName: '`NumCpt`', nullable: false)]
    #[Groups(['GetCollection:UserCompte', 'Get:UserCompte'])]
    private ?Compte $compte = null;  // Relier la colonne 'NumCpt' de Compte avec Numcpt de UserCompte


    #[ORM\Column(name: '`code_comptes`', type: 'integer', length: 6, nullable: true)]
    #[Assert\Length(max: 6)]
    #[Groups(['GetCollection:UserCompte', 'Get:UserCompte', 'GetCollection:User', 'Get:User'])]
    private ?string $codeComptes = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:PosteAccess', 'Get:PosteAccess'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:PosteAccess', 'Get:PosteAccess'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCompte(): ?Compte
    {
        return $this->compte;
    }

    public function setCompte(?Compte $compte): static
    {
        $this->compte = $compte;

        return $this;
    }

    public function getCodeComptes(): ?int
    {
        return $this->codeComptes;
    }

    public function setCodeComptes(?int $codeComptes): static
    {
        $this->codeComptes = $codeComptes;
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
}
