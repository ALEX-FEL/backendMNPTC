<?php

namespace App\Entity\Rh; 

use App\Entity\Core\User;
use App\Entity\Projet\Projet;
use App\Repository\Rh\PermissionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: PermissionRepository::class)]
#[ORM\Table(name: '`rh_permission`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_PERMISSION', columns: ['search'])]
class Permission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'permissions')]
    #[ORM\JoinColumn(name: '`personnel`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?User $demandeur = null;

    #[ORM\Column(name: '`date_debut`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: '`date_fin`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(name: '`motif`', type: 'text', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'permissions')]
    #[ORM\JoinColumn(name: '`personnel_remplacant`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?User $personnelRemplacant = null;

    #[ORM\Column(name: '`statut`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $statut = null;

    #[ORM\Column(name: '`cible`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $cible = null;

    #[ORM\Column(name: '`commentaire`', type: 'text', nullable: true)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`justificatif_statut`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $justificatifStatut = null;

    #[ORM\Column(name: '`type_demande`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Permission', 'Get:Permission'])]
    private ?string $typeDemande = null;
    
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

    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: 'permissions')]
    #[ORM\JoinColumn(name: '`projet`', referencedColumnName: '`id`', nullable: true)]
    private ?Projet $projet = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDemandeur(): ?User
    {
        return $this->demandeur;
    }

    public function setDemandeur(?User $demandeur): static
    {
        $this->demandeur = $demandeur;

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
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateDebut);
                if ($convertedDate) {
                    break; // Conversion réussie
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
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateFin);
                if ($convertedDate) {
                    break; // Conversion réussie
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

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $motif): static
    {
        $this->motif = $motif;
        $this->updateSearchField();

        return $this;
    }

    public function getPersonnelRemplacant(): ?User
    {
        return $this->personnelRemplacant;
    }

    public function setPersonnelRemplacant(?User $personnelRemplacant): static
    {
        $this->personnelRemplacant = $personnelRemplacant;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;
        $this->updateSearchField();

        return $this;
    }

    public function getCible(): ?string
    {
        return $this->cible;
    }

    public function setCible(?string $cible): static
    {
        $this->cible = $cible;
        $this->updateSearchField();

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;
        $this->updateSearchField();

        return $this;
    }

    public function getJustificatifStatut(): ?string
    {
        return $this->justificatifStatut;
    }

    public function setJustificatifStatut(?string $justificatifStatut): static
    {
        $this->justificatifStatut = $justificatifStatut;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeDemande(): ?string
    {
        return $this->typeDemande;
    }

    public function setTypeDemande(?string $typeDemande): static
    {
        $this->typeDemande = $typeDemande;
        $this->updateSearchField();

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

    /**
     * Met à jour le champ `search` en combinant `username`, `email`, ..., et `about`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search =
            ($this->dateDebut ? $this->dateDebut->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateFin ? $this->dateFin->format('Y-m-d') : '') . ' <br/> ' .
            ($this->motif ?? '') . ' <br/> ' .
            ($this->commentaire ?? '') . ' <br/> ' .
            ($this->justificatifStatut ?? '') . ' <br/> ' .
            ($this->typeDemande ?? '') . ' <br/> ' .
            ($this->observation ?? '');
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

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }
}
