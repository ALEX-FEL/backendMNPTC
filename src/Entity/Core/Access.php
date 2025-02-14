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
#[ORM\Table(name: '`rh_page`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['name'], errorPath: 'name', message: 'There is already an access with this name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_ACCESS', fields: ['name'])]
#[ORM\Index(name: 'IDX_SEARCH_ACCESS', columns: ['search'])]
class Access
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id_page`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Access', 'GetCollection:RoleAccess', 'Get:RoleAccess', 'Get:Access'])]
    private ?int $id = null;

    #[ORM\Column(name: '`valeur`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Access', 'Get:Access', 'GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?string $name = null;

    #[ORM\Column(name: '`nom_page`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Access', 'Get:Access', 'GetCollection:RoleAccess', 'Get:RoleAccess', 'GetCollection:Role', 'Get:Role'])]
    private ?string $description = null;

    #[ORM\Column(name: '`categorie`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['gestion', 'ressources Humaine', 'Comptabilité', 'DCAO', 'Production', 'tiers', 'ekiosque', 'Parametrage'], message: 'verify your value')]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Access', 'Get:Access', 'GetCollection:Role', 'Get:Role'])]
    private ?string $categorie = null;

    #[ORM\Column(name: '`sous_categorie`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['trésorerie', 'Virement Interne', 'J Charge Divers', 'J RH', 'J Emprunt', 'J Vente', 'J Achat', 'Budget', 'Cas Fonctionement', 'Expert', 'Projet R&D', 'Projet Production', 'Risque Fiscal', 'Etat Comptable', 'Achat Extra Spécial'], message: 'Verify your entries')]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Access', 'Get:Access', 'GetCollection:Role', 'Get:Role'])]
    private ?string $sousCategorie = null;

    // #[ORM\Column(name: '`is_dashbord`', type: 'boolean', options: ["default" => false], nullable: false)]
    // #[Groups(['GetCollection:Access', 'Get:Access'])]
    // private ?bool $isDashbord = null;

    // #[ORM\Column(name: '`sous_menu`', type: 'integer', nullable: false)]
    // #[Groups(['GetCollection:Access', 'Get:Access'])]
    // private ?int $sousMenu = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Access'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Access', 'Get:Access'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 510, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, RoleAccess>
     */
    #[ORM\OneToMany(targetEntity: RoleAccess::class, mappedBy: 'access')]
    private Collection $RoleAccess;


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
    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?string $categorie): static
    {
        $this->categorie = $categorie;
        $this->updateSearchField();
        return $this;
    }
    public function getSousCategorie(): ?string
    {
        return $this->sousCategorie;
    }

    public function setSousCategorie(?string $sousCategorie): static
    {
        $this->sousCategorie = $sousCategorie;
        $this->updateSearchField();
        return $this;
    }
    // public function getIsDashbord(): ?string
    // {
    //     return $this->isDashbord;
    // }

    // public function setIsDashbord(?string $isDashbord): static
    // {
    //     $this->isDashbord = $isDashbord;
    //     $this->updateSearchField();
    //     return $this;
    // }
    // public function getSousMenu(): ?string
    // {
    //     return $this->sousMenu;
    // }

    // public function setSousMenu(?string $sousMenu): static
    // {
    //     $this->sousMenu = $sousMenu;
    //     $this->updateSearchField();
    //     return $this;
    // }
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
        $this->search = $this->name . ' <br/> ' . ($this->description ?? '') . ' <br/> ' . ($this->categorie ?? '') . ' <br/> ' . ($this->sousCategorie ?? '');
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
    public function getPosteAccesses(): Collection
    {
        return $this->RoleAccess;
    }

    public function addPosteAccess(RoleAccess $RoleAccess): static
    {
        if (!$this->RoleAccess->contains($RoleAccess)) {
            $this->RoleAccess->add($RoleAccess);
            $RoleAccess->setAccess($this);
        }

        return $this;
    }

    public function removePosteAccess(RoleAccess $RoleAccess): static
    {
        if ($this->RoleAccess->removeElement($RoleAccess)) {
            // set the owning side to null (unless already changed)
            if ($RoleAccess->getAccess() === $this) {
                $RoleAccess->setAccess(null);
            }
        }

        return $this;
    }

}