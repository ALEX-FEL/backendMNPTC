<?php

namespace App\Entity\Forms;

use App\Entity\Projet\Projet; 
use App\Repository\Forms\ListeFormsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ListeFormsRepository::class)]
#[ORM\Table(name: '`form_liste`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_FORMS', columns: ['search'])]
class ListeForms
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms'])]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?string $description = null;

    #[ORM\Column(name: '`approbateurs`', type: 'json', nullable: true)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?array $Approbateurs = null;

    #[ORM\Column(name: '`validateurs`', type: 'json', nullable: true)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?array $Validateurs = null;

    #[ORM\Column(name: '`categorie`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $categorie = null;

    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: 'listeForms')]
    #[ORM\JoinColumn(name: '`projet`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ListeForms', 'Get:ChampFoListeFormsrms'])]
    private ?Projet $projet = null; 

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:ListeForms'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ListeForms', 'Get:ListeForms'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, ChampForms>
     */
    #[ORM\OneToMany(targetEntity: ChampForms::class, mappedBy: 'formulaire')]
    private Collection $champForms;

    /**
     * @var Collection<int, ValeurChamp>
     */
    #[ORM\OneToMany(targetEntity: ValeurChamp::class, mappedBy: 'formulaire')]
    private Collection $valeurChamps;

    public function __construct()
    {
        $this->champForms = new ArrayCollection();
        $this->valeurChamps = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;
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

    public function getApprobateurs(): ?array
    {
        return $this->Approbateurs;
    }

    public function setApprobateurs(mixed $Approbateurs): static
    {
        if ($Approbateurs === '' || $Approbateurs === 'null' || $Approbateurs === null) {
            if ($this->Approbateurs !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->Approbateurs = null;
            }
        } elseif ($Approbateurs == 0) {
            $this->Approbateurs = NULL;
        } elseif (!is_array($Approbateurs)) {
            $this->Approbateurs = [$Approbateurs];
        } else {
            $this->Approbateurs = $Approbateurs;
        }

        return $this;
    }

    public function getValidateurs(): ?array
    {
        return $this->Validateurs;
    }

    public function setValidateurs(mixed $Validateurs): static
    {
        if ($Validateurs === '' || $Validateurs === 'null' || $Validateurs === null) {
            if ($this->Validateurs !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->Validateurs = null;
            }
        } elseif ($Validateurs == 0) {
            $this->Validateurs = NULL;
        } elseif (!is_array($Validateurs)) {
            $this->Validateurs = [$Validateurs];
        } else {
            $this->Validateurs = $Validateurs;
        }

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

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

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
            ($this->nom ?? '') . ' <br/> ' .
            ($this->description ?? '') . ' <br/> ' .
            ($this->categorie ?? '');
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
     * @return Collection<int, ChampForms>
     */
    public function getChampForms(): Collection
    {
        return $this->champForms;
    }

    public function addChampForms(ChampForms $champForms): static
    {
        if (!$this->champForms->contains($champForms)) {
            $this->champForms->add($champForms);
            $champForms->setFormulaire($this);
        }

        return $this;
    }

    public function removeChampForms(ChampForms $champForms): static
    {
        if ($this->champForms->removeElement($champForms)) {
            // set the owning side to null (unless already changed)
            if ($champForms->getFormulaire() === $this) {
                $champForms->setFormulaire(null);
            }
        }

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
            $valeurChamp->setFormulaire($this);
        }

        return $this;
    }

    public function removeValeurChamp(ValeurChamp $valeurChamp): static
    {
        if ($this->valeurChamps->removeElement($valeurChamp)) {
            // set the owning side to null (unless already changed)
            if ($valeurChamp->getFormulaire() === $this) {
                $valeurChamp->setFormulaire(null);
            }
        }

        return $this;
    }
}
