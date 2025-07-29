<?php

namespace App\Entity\Forms; 

use App\Repository\Forms\ChampFormsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChampFormsRepository::class)]
#[ORM\Table(name: '`form_champs`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_FORMS', columns: ['search'])]
class ChampForms
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ListeForms::class, inversedBy: 'champForms')]
    #[ORM\JoinColumn(name: '`formulaire`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?ListeForms $formulaire = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?string $name = null;

    #[ORM\Column(name: '`label`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?string $label = null;

    #[ORM\Column(name: '`type`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?string $type = null;

    #[ORM\Column(name: '`related_to`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?string $RelatedTo = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?array $options = null;

    #[ORM\Column(name: '`is_obligatoire`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?bool $isObligatoire = false;

    #[ORM\Column(name: '`numeroOrdre`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ChampForms', 'Get:ChampForms'])]

    private ?int $numeroOrdre = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:GroupeTravail'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:GroupeTravail', 'Get:GroupeTravail'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:GroupeTravail', 'Get:GroupeTravail'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;


    /**
     * @var Collection<int, ValeurChamp>
     */
    #[ORM\OneToMany(targetEntity: ValeurChamp::class, mappedBy: 'champFormulaire')]
    private Collection $valeurChamps;

    public function __construct()
    {
        $this->valeurChamps = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFormulaire(): ?ListeForms
    {
        return $this->formulaire;
    }

    public function setFormulaire(?ListeForms $formulaire): static
    {
        $this->formulaire = $formulaire;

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

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;
        $this->updateSearchField();

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        $this->updateSearchField();

        return $this;
    }

    public function getRelatedTo(): ?string
    {
        return $this->RelatedTo;
    }

    public function setRelatedTo(?string $RelatedTo): static
    {
        $this->RelatedTo = $RelatedTo;
        $this->updateSearchField();

        return $this;
    }

    public function getOptions(): ?array
    {
        return $this->options;
    }

    public function setOptions(mixed $options): static
    {
        if ($options === '' || $options === 'null' || $options === null) {
            if ($this->options !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->options = null;
            }
        } elseif ($options == 0) {
            $this->options = NULL;
        } elseif (!is_array($options)) {
            $this->options = [$options];
        } else {
            $this->options = $options;
        }

        return $this;
    }

    public function isObligatoire(): ?bool
    {
        return $this->isObligatoire;
    }

    public function setisObligatoire(bool $isObligatoire): static
    {
        $this->isObligatoire = $isObligatoire;

        return $this;
    }

    public function getNumeroOrdre(): ?int
    {
        return $this->numeroOrdre;
    }

    public function setNumeroOrdre(?int $numeroOrdre): static
    {
        $this->numeroOrdre = $numeroOrdre;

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
        $this->search =
        ($this->name ?? '') . ' <br/> ' .
        ($this->label ?? '') . ' <br/> ' .
        ($this->type ?? '') . ' <br/> ' .
        ($this->RelatedTo ?? '');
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
     * @return Collection<int, ValeurChamp>
     */
    public function getValeurChamps(): Collection
    {
        return $this->valeurChamps;
    }

    public function addValeurChamp(ValeurChamp $valeurChamp): static
    {
        if (!$this->valeurChamps->contains($valeurChamp)) {
            $this->valeurChamps->add($valeurChamp);
            $valeurChamp->setChampFormulaire($this);
        }

        return $this;
    }

    public function removeValeurChamp(ValeurChamp $valeurChamp): static
    {
        if ($this->valeurChamps->removeElement($valeurChamp)) {
            // set the owning side to null (unless already changed)
            if ($valeurChamp->getChampFormulaire() === $this) {
                $valeurChamp->setChampFormulaire(null);
            }
        }

        return $this;
    }
}
