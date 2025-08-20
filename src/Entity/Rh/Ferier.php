<?php

namespace App\Entity\Rh;

use App\Repository\Rh\FerierRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: FerierRepository::class)]
#[ORM\Table(name: '`rh_ferier`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_FERIER', columns: ['search'])]
class Ferier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_ferier`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?string $nomFerier = null;

    #[ORM\Column(name: '`date`', type: Types::DATETIME_IMMUTABLE, nullable: false)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    #[Assert\NotBlank]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:ProgrammationConge'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ProgrammationConge', 'Get:ProgrammationConge'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ProgrammationConge', 'Get:ProgrammationConge'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomFerier(): ?string
    {
        return $this->nomFerier;
    }

    public function setNomFerier(?string $nomFerier): static
    {
        $this->nomFerier = $nomFerier;
        $this->updateSearchField();

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function isDelete(): ?bool
    {
        return $this->isDelete;
    }

    public function getIsDelete(): ?bool
    {
        return $this->isDelete;
    }

    public function setIsDelete(?bool $isDelete): static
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

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->nomFerier ?? '';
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
}