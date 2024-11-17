<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\AppRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: AppRepository::class)]
#[ORM\Table(name: '`core_apps`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['name'], errorPath: 'name', message: 'There is already an app with that name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_APP', fields: ['name'])]
#[ORM\Index(name: 'IDX_SEARCH_APP', columns: ['search'])]
class App
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:App', 'Get:App'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:App', 'Get:App'])]
    private ?string $name = null;

    #[ORM\Column(name: '`description`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:App', 'Get:App'])]
    private ?string $description = null;

    #[ORM\Column(name: '`is_activated`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:App', 'Get:App'])]
    private ?bool $isActivated = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:App', 'Get:App'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 510, nullable: true)]
    private ?string $search = null;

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

    public function isActivated(): ?bool
    {
        return $this->isActivated;
    }

    public function getActivated(): ?bool
    {
        return $this->isActivated;
    }

    public function setActivated(bool $isActivated): static
    {
        $this->isActivated = $isActivated;

        return $this;
    }

    #[ORM\PrePersist]
    public function updateTimestamps()
    {
        $this->setCreatedAt(new \DateTimeImmutable);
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

    /**
     * Met à jour le champ `search` en combinant `name` et `description`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->name . ' <br/> ' . ($this->description ?? '');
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
