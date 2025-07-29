<?php

namespace App\Entity\Projet;

use App\Entity\Core\User;
use App\Repository\Projet\TacheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\MaxDepth;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
#[ORM\Table(name: '`tache`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_TACHE', columns: ['search'])]
class Tache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Tache','Get:Notification', 'Get:Tache', 'GetCollection:Livrable', 'GetCollection:LogAction', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: 'taches')]
    #[ORM\JoinColumn(name: '`projet`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'GetCollection:LogAction', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?Projet $projet = null;

    #[ORM\Column(name: '`nomTache`', type: 'string', length: 300, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Tache','Get:Notification', 'Get:Tache', 'GetCollection:Livrable', 'GetCollection:LogAction', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?string $nomTache = null;

    #[ORM\Column(name: '`date_debut`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: '`date_fin`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(name: '`statut`', type: 'string', length: 300, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?string $statut = 'Pas Commencé';

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'tachesDependance')]
    #[ORM\JoinColumn(name: '`dependance`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    #[MaxDepth(1)]
    private ?self $dependance = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'dependance')]
    #[MaxDepth(1)]
    private Collection $tachesDependance;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'sousTaches')]
    #[ORM\JoinColumn(name: '`parent_tache`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    #[MaxDepth(1)]
    private ?self $parentTache = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parentTache')]
    #[MaxDepth(1)]
    private Collection $sousTaches;

    #[ORM\Column(name: '`justificatif_achevement`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?string $justificatifAchevement = null;

    #[ORM\Column(name: '`niveau_priorite`', type: 'string', length: 100, nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?string $niveauPriorite = null;

    #[ORM\Column(name: '`Commentaire`', type: 'string', length: 250, nullable: true)]
    #[Assert\Length(max: 250)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?string $Commentaire = null;

    #[ORM\ManyToOne(targetEntity: Livrable::class, inversedBy: 'taches')]
    #[ORM\JoinColumn(name: '`livrable`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?Livrable $livrable = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Tache'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, PieceJointe>
     */
    #[ORM\OneToMany(targetEntity: PieceJointe::class, mappedBy: 'tache')]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private Collection $pieceJointes;

    /**
     * @var Collection<int, Actualite>
     */
    #[ORM\OneToMany(targetEntity: Actualite::class, mappedBy: 'tache', orphanRemoval: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private Collection $actualites;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'tache', orphanRemoval: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private Collection $commentaires;

    /**
     * @var Collection<int, DifficulteRencontre>
     */
    #[ORM\OneToMany(targetEntity: DifficulteRencontre::class, mappedBy: 'tache')]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private Collection $difficulteRencontres;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'taches')]
    #[ORM\JoinColumn(name: '`responsable`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Commentaire', 'Get:Commentaire', 'GetCollection:Actualite', 'Get:Actualite'])]
    private ?User $responsable = null;

    #[ORM\ManyToOne(targetEntity: DocumentType::class, inversedBy: 'Taches')]
    #[ORM\JoinColumn(name: '`documentType`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?DocumentType $documentType = null;

    #[ORM\Column(name: '`isArchive`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private ?bool $isArchive = false;

    #[ORM\ManyToOne(targetEntity: ListeTache::class, inversedBy: 'Taches')]
    #[ORM\JoinColumn(name: '`listeTache`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?ListeTache $listeTache = null;

    #[ORM\Column(name: '`numero_ordre`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache'])]
    private ?int $numeroOrdre = null;

    public function __construct()
    {
        $this->tachesDependance = new ArrayCollection();
        $this->sousTaches = new ArrayCollection();
        $this->pieceJointes = new ArrayCollection();
        $this->actualites = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
        $this->difficulteRencontres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getNomTache(): ?string
    {
        return $this->nomTache;
    }

    public function setNomTache(string $nomTache): static
    {
        $this->nomTache = $nomTache;
        $this->updateSearchField();
        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(null|string|\DateTimeInterface $dateDebut): self
    {
        if ($dateDebut === null) {
            $this->dateDebut = null;
        } elseif (is_string($dateDebut)) {
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;
            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateDebut);
                if ($convertedDate) {
                    break;
                }
            }
            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateDebut : $dateDebut. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }
            $this->dateDebut = $convertedDate;
        } elseif ($dateDebut instanceof \DateTimeInterface) {
            $this->dateDebut = new \DateTime($dateDebut->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateDebut est invalide. Attendu : null, string ou \DateTimeInterface.");
        }
        $this->updateSearchField();
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(null|string|\DateTimeInterface $dateFin): self
    {
        if ($dateFin === null) {
            $this->dateFin = null;
        } elseif (is_string($dateFin)) {
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;
            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateFin);
                if ($convertedDate) {
                    break;
                }
            }
            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateFin : $dateFin. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }
            $this->dateFin = $convertedDate;
        } elseif ($dateFin instanceof \DateTimeInterface) {
            $this->dateFin = new \DateTime($dateFin->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateFin est invalide. Attendu : null, string ou \DateTimeInterface.");
        }
        $this->updateSearchField();
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        $this->updateSearchField();
        return $this;
    }

    public function getDependance(): ?self
    {
        return $this->dependance;
    }

    public function setDependance(?self $dependance): static
    {
        $this->dependance = $dependance;
        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getTachesDependance(): Collection
    {
        return $this->tachesDependance;
    }

    public function addTachesDependance(self $tachesDependance): static
    {
        if (!$this->tachesDependance->contains($tachesDependance)) {
            $this->tachesDependance->add($tachesDependance);
            $tachesDependance->setDependance($this);
        }
        return $this;
    }

    public function removeTachesDependance(self $tachesDependance): static
    {
        if ($this->tachesDependance->removeElement($tachesDependance)) {
            if ($tachesDependance->getDependance() === $this) {
                $tachesDependance->setDependance(null);
            }
        }
        return $this;
    }

    public function getParentTache(): ?self
    {
        return $this->parentTache;
    }

    public function setParentTache(?self $parentTache): static
    {
        $this->parentTache = $parentTache;
        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getSousTaches(): Collection
    {
        return $this->sousTaches;
    }

    public function addSousTache(self $sousTache): static
    {
        if (!$this->sousTaches->contains($sousTache)) {
            $this->sousTaches->add($sousTache);
            $sousTache->setParentTache($this);
        }
        return $this;
    }

    public function removeSousTache(self $sousTache): static
    {
        if ($this->sousTaches->removeElement($sousTache)) {
            if ($sousTache->getParentTache() === $this) {
                $sousTache->setParentTache(null);
            }
        }
        return $this;
    }

    public function getJustificatifAchevement(): ?string
    {
        return $this->justificatifAchevement;
    }

    public function setJustificatifAchevement(?string $justificatifAchevement): static
    {
        $this->justificatifAchevement = $justificatifAchevement;
        return $this;
    }

    public function getNiveauPriorite(): ?string
    {
        return $this->niveauPriorite;
    }

    public function setNiveauPriorite(string $niveauPriorite): static
    {
        $this->niveauPriorite = $niveauPriorite;
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->Commentaire;
    }

    public function setCommentaire(?string $Commentaire): static
    {
        $this->Commentaire = $Commentaire;
        $this->updateSearchField();
        return $this;
    }

    public function getLivrable(): ?Livrable
    {
        return $this->livrable;
    }

    public function setLivrable(?Livrable $livrable): static
    {
        $this->livrable = $livrable;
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

    public function getDocumentType(): ?DocumentType
    {
        return $this->documentType;
    }

    public function setDocumentType(?DocumentType $documentType): static
    {
        $this->documentType = $documentType;
        return $this;
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search =
            ($this->nomTache ?? '') . ' <br/> ' .
            ($this->dateDebut ? $this->dateDebut->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateFin ? $this->dateFin->format('Y-m-d') : '') . ' <br/> ' .
            ($this->statut ?? '') . ' <br/> ' .
            ($this->Commentaire ?? '');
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
     * @return Collection<int, PieceJointe>
     */
    public function getPieceJointes(): Collection
    {
        return $this->pieceJointes;
    }

    public function addPieceJointe(PieceJointe $pieceJointe): static
    {
        if (!$this->pieceJointes->contains($pieceJointe)) {
            $this->pieceJointes->add($pieceJointe);
            $pieceJointe->setTache($this);
        }
        return $this;
    }

    public function removePieceJointe(PieceJointe $pieceJointe): static
    {
        if ($this->pieceJointes->removeElement($pieceJointe)) {
            if ($pieceJointe->getTache() === $this) {
                $pieceJointe->setTache(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Actualite>
     */
    public function getActualites(): Collection
    {
        return $this->actualites;
    }

    public function addActualite(Actualite $actualite): static
    {
        if (!$this->actualites->contains($actualite)) {
            $this->actualites->add($actualite);
            $actualite->setTache($this);
        }
        return $this;
    }

    public function removeActualite(Actualite $actualite): static
    {
        if ($this->actualites->removeElement($actualite)) {
            if ($actualite->getTache() === $this) {
                $actualite->setTache(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setTache($this);
        }
        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            if ($commentaire->getTache() === $this) {
                $commentaire->setTache(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, DifficulteRencontre>
     */
    public function getDifficulteRencontres(): Collection
    {
        return $this->difficulteRencontres;
    }

    public function addDifficulteRencontre(DifficulteRencontre $difficulteRencontre): static
    {
        if (!$this->difficulteRencontres->contains($difficulteRencontre)) {
            $this->difficulteRencontres->add($difficulteRencontre);
            $difficulteRencontre->setTache($this);
        }
        return $this;
    }

    public function removeDifficulteRencontre(DifficulteRencontre $difficulteRencontre): static
    {
        if ($this->difficulteRencontres->removeElement($difficulteRencontre)) {
            if ($difficulteRencontre->getTache() === $this) {
                $difficulteRencontre->setTache(null);
            }
        }
        return $this;
    }

    public function getResponsable(): ?User
    {
        return $this->responsable;
    }

    public function setResponsable(?User $responsable): static
    {
        $this->responsable = $responsable;
        return $this;
    }

    public function getIsArchive(): ?bool
    {
        return $this->isArchive;
    }

    public function setIsArchive(bool $isArchive): static
    {
        $this->isArchive = $isArchive;
        return $this;
    }

    public function getListeTache(): ?ListeTache
    {
        return $this->listeTache;
    }

    public function setListeTache(?ListeTache $listeTache): static
    {
        $this->listeTache = $listeTache;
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
}   