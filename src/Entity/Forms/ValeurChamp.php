<?php

namespace App\Entity\Forms;

use App\Entity\Core\User;
use App\Repository\Forms\ValeurChampRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ValeurChampRepository::class)]
#[ORM\Table(name: '`form_valeur_champs`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_FORMS', columns: ['search'])]
class ValeurChamp
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ListeForms::class, inversedBy: 'valeurChamps')]
    #[ORM\JoinColumn(name: '`formulaire`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?ListeForms $formulaire = null;

    #[ORM\ManyToOne(targetEntity: ChampForms::class, inversedBy: 'valeurChamps')]
    #[ORM\JoinColumn(name: '`champ_forms`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?ChampForms $champFormulaire = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $valeur = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?string $submissionId = null;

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

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?User $soumissionnaire = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?array $avis = null;
    
    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:ValeurChamp', 'Get:ValeurChamp'])]
    private ?array $approbateursExtra = null; // Nouveau champ JSON pour posteSup et chefDepartement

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

    public function getChampFormulaire(): ?ChampForms
    {
        return $this->champFormulaire;
    }

    public function setChampFormulaire(?ChampForms $champFormulaire): static
    {
        $this->champFormulaire = $champFormulaire;
        return $this;
    }

    public function getValeur(): ?string
    {
        return $this->valeur;
    }

    public function setValeur(?string $valeur): static
    {
        $this->valeur = $valeur;
        $this->updateSearchField();
        return $this;
    }

    public function getSubmissionId(): ?string
    {
        return $this->submissionId;
    }
    
    public function setSubmissionId(string $submissionId): self
    {
        $this->submissionId = $submissionId;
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
     * Met à jour le champ `search` en combinant `valeur`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = ($this->valeur ?? '');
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

    public function getSoumissionnaire(): ?User
    {
        return $this->soumissionnaire;
    }

    public function setSoumissionnaire(?User $soumissionnaire): static
    {
        $this->soumissionnaire = $soumissionnaire;
        return $this;
    }

    public function getAvis(): ?array
    {
        return $this->avis;
    }

    public function setAvis(?array $avis): static
    {
        if ($avis === null || empty($avis)) {
            $this->avis = null;
            return $this;
        }

        // Validation du format attendu pour chaque entrée dans le tableau
        foreach ((array)$avis as $entry) {
            if (!is_array($entry) || !isset($entry['personnel']) || !isset($entry['avis']) || !isset($entry['commentaire'])) {
                throw new \InvalidArgumentException("Chaque entrée du champ 'avis' doit contenir 'personnel', 'avis' et 'commentaire'.");
            }
            
        }

        $this->avis = $avis;
        return $this;
    }

    public function addAvis(string $personnel, string $avis, ?string $commentaire = null): static
    {
       

        $newAvis = [
            'personnel' => $personnel,
            'avis' => $avis,
            'commentaire' => $commentaire ?? ''
        ];

        if ($this->avis === null) {
            $this->avis = [$newAvis];
        } else {
            $this->avis[] = $newAvis;
        }

        return $this;
    }

    
    public function getApprobateursExtra(): ?array
    {
        return $this->approbateursExtra;
    }

    public function setApprobateursExtra(?array $approbateursExtra): self
    {
        
        if ($approbateursExtra === null || empty($approbateursExtra)) {
            $this->approbateursExtra = null;
            return $this;
        }
        $this->approbateursExtra = $approbateursExtra;
        return $this;
    }
}