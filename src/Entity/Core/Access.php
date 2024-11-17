<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\AccessRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: AccessRepository::class)]
#[ORM\Table(name: '`core_accesses`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['name'], errorPath: 'name', message: 'There is already an access with this name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_ACCESS', fields: ['name'])]
#[ORM\Index(name: 'IDX_SEARCH_ACCESS', columns: ['search'])]
class Access
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?string $name = null;

    #[ORM\Column(name: '`description`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?string $description = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 510, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, RoleAccess>
     */
    #[ORM\OneToMany(targetEntity: RoleAccess::class, mappedBy: 'access', orphanRemoval: true)]
    private Collection $roleAccesses;

    public function __construct()
    {
        $this->roleAccesses = new ArrayCollection();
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

    /**
     * @return Collection<int, RoleAccess>
     */
    public function getRoleAccesses(): Collection
    {
        return $this->roleAccesses;
    }

    public function addRoleAccess(RoleAccess $roleAccess): static
    {
        if (!$this->roleAccesses->contains($roleAccess)) {
            $this->roleAccesses->add($roleAccess);
            $roleAccess->setAccess($this);
        }

        return $this;
    }

    public function removeRoleAccess(RoleAccess $roleAccess): static
    {
        if ($this->roleAccesses->removeElement($roleAccess)) {
            // set the owning side to null (unless already changed)
            if ($roleAccess->getAccess() === $this) {
                $roleAccess->setAccess(null);
            }
        }

        return $this;
    }
}