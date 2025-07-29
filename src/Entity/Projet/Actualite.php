<?php

namespace App\Entity\Projet;

use App\Entity\Core\User;
use App\Repository\Projet\ActualiteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ActualiteRepository::class)]
#[ORM\Table(name: '`tache_actualite`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_ACTUALITE', columns: ['search'])]
class Actualite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Tache::class, inversedBy: 'actualites')]
    #[ORM\JoinColumn(name: '`tache`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite', 'GetCollection:LogAction'])]
    private ?Tache $tache = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 300, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?string $name = null;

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

    #[ORM\Column(name: '`typeOperation`', type: 'string', length: 300, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?string $typeOperation = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'actualites')]
    #[ORM\JoinColumn(name: '`auteur`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite', 'GetCollection:Tache', 'Get:Tache'])]
    private ?User $auteur = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTache(): ?Tache
    {
        return $this->tache;
    }

    public function setTache(?Tache $tache): static
    {
        $this->tache = $tache;

        return $this;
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

    public function getTypeOperation(): ?string
    {
        return $this->typeOperation;
    }

    public function setTypeOperation(?string $typeOperation): static
    {
        $this->typeOperation = $typeOperation;

        return $this;
    }

    public function getAuteur(): ?User
    {
        return $this->auteur;
    }

    public function setAuteur(?User $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

}
