<?php

namespace App\Entity\Projet;

use App\Repository\Projet\IndicateurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: IndicateurRepository::class)]
#[ORM\Table(name: '`projet_indicateur`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_INDICATEUR', columns: ['search'])]
class Indicateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?int $id = null;


    #[ORM\Column(name: '`typePrestation`', type: 'string', length: 250, nullable: true)]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]

    private ?string $TypePrestation = null;




    // #[ORM\Column(name: '`name`', type: 'string', length: 250, nullable: true)]
    // #[Assert\Length(max: 300)]
    // #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    // private ?string $name = null;

    // #[ORM\Column(name: '`categorie`', type: 'string', length: 300, nullable: true)]
    // #[Assert\Choice(choices: ['Indicateurs Coûts', 'Indicateurs Délais', 'Indicateurs Qualités'], message: 'The value is incorrect.')]
    // #[Assert\Length(max: 300)]
    // #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    // private ?string $categorie = null;


    // #[ORM\Column(name: '`valeur`', type: 'float', nullable: true)]
    // #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    // private ?float $valeur = null;


    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Indicateur'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    #[ORM\Column(name: '`taux_ecart_cout`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxEcartCout = null;

    #[ORM\Column(name: '`taux_rentabilite`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxRentabilite = null;

    #[ORM\Column(name: '`taux_cout_penalite`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxCoutPenalite = null;

    #[ORM\Column(name: '`taux_ecart_delai_projet`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxEcartDelaiProjet = null;

    #[ORM\Column(name: '`taux_ecart_delai_activites`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxEcartDelaiActivites = null;

    #[ORM\Column(name: '`taux_retard_paiement`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxRetardPaiement = null;

    #[ORM\Column(name: '`taux_satisfaction_client`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxSatisfactionClient = null;

    #[ORM\Column(name: '`taux_satisfaction_partenaire`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxSatisfactionPartenaire = null;

    #[ORM\Column(name: '`taux_realisation_tache`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'GetCollection:LogAction', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $tauxRealisationTache = null;


    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'typePrestation')]
    private Collection $projets;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypePrestation(): string
    {
        return $this->TypePrestation;
    }

    public function setTypePrestation(string $TypePrestation): static
    {
        $this->TypePrestation = $TypePrestation;
        $this->updateSearchField();

        return $this;
    }


    // public function getValeur(): ?float
    // {
    //     return $this->valeur;
    // }

    // public function setValeur(?float $valeur): static
    // {
    //     $this->valeur = $valeur;
    //     $this->updateSearchField();

    //     return $this;
    // }

    // public function getName(): ?string
    // {
    //     return $this->name;
    // }

    // public function setName(string $name): static
    // {
    //     $this->name = $name;

    //     return $this;
    // }

    // public function getCategorie(): ?string
    // {
    //     return $this->categorie;
    // }

    // public function setCategorie(?string $categorie): static
    // {
    //     $this->categorie = $categorie;

    //     return $this;
    // }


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

    public function getTauxEcartCout(): ?float
    {
        return $this->tauxEcartCout;
    }

    public function setTauxEcartCout(?float $tauxEcartCout): static
    {
        $this->tauxEcartCout = $tauxEcartCout;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxRentabilite(): ?float
    {
        return $this->tauxRentabilite;
    }

    public function setTauxRentabilite(?float $tauxRentabilite): static
    {
        $this->tauxRentabilite = $tauxRentabilite;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxCoutPenalite(): ?float
    {
        return $this->tauxCoutPenalite;
    }

    public function setTauxCoutPenalite(?float $tauxCoutPenalite): static
    {
        $this->tauxCoutPenalite = $tauxCoutPenalite;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxEcartDelaiProjet(): ?float
    {
        return $this->tauxEcartDelaiProjet;
    }

    public function setTauxEcartDelaiProjet(?float $tauxEcartDelaiProjet): static
    {
        $this->tauxEcartDelaiProjet = $tauxEcartDelaiProjet;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxEcartDelaiActivites(): ?float
    {
        return $this->tauxEcartDelaiActivites;
    }

    public function setTauxEcartDelaiActivites(?float $tauxEcartDelaiActivites): static
    {
        $this->tauxEcartDelaiActivites = $tauxEcartDelaiActivites;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxRetardPaiement(): ?float
    {
        return $this->tauxRetardPaiement;
    }

    public function setTauxRetardPaiement(?float $tauxRetardPaiement): static
    {
        $this->tauxRetardPaiement = $tauxRetardPaiement;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxSatisfactionClient(): ?float
    {
        return $this->tauxSatisfactionClient;
    }

    public function setTauxSatisfactionClient(?float $tauxSatisfactionClient): static
    {
        $this->tauxSatisfactionClient = $tauxSatisfactionClient;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxSatisfactionPartenaire(): ?float
    {
        return $this->tauxSatisfactionPartenaire;
    }

    public function setTauxSatisfactionPartenaire(?float $tauxSatisfactionPartenaire): static
    {
        $this->tauxSatisfactionPartenaire = $tauxSatisfactionPartenaire;
        $this->updateSearchField();

        return $this;
    }

    public function getTauxRealisationTache(): ?float
    {
        return $this->tauxRealisationTache;
    }

    public function setTauxRealisationTache(?float $tauxRealisationTache): static
    {
        $this->tauxRealisationTache = $tauxRealisationTache;
        $this->updateSearchField();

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
            ($this->TypePrestation ?? '') . ' <br/> ' .
            ($this->tauxCoutPenalite ?? '') . ' <br/> ' .
            ($this->tauxEcartCout ?? '') . ' <br/> ' .
            ($this->tauxEcartDelaiActivites ?? '') . ' <br/> ' .
            ($this->tauxEcartDelaiProjet ?? '') . ' <br/> ' .
            ($this->tauxRealisationTache ?? '') . ' <br/> ' .
            ($this->tauxRentabilite ?? '') . ' <br/> ' .
            ($this->tauxRetardPaiement ?? '') . ' <br/> ' .
            ($this->tauxSatisfactionClient ?? '') . ' <br/> ' .
            ($this->tauxSatisfactionPartenaire ?? '');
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
     * @return Collection<int, Projet>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setIndicateur($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getIndicateur() === $this) {
                $projet->setIndicateur(null);
            }
        }

        return $this;
    }
}
