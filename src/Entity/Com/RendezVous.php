<?php

namespace App\Entity\Com;

use App\Entity\Core\User;
use App\Entity\Projet\Projet;
use App\Repository\Com\RendezVousRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RendezVousRepository::class)]
#[ORM\Table(name: '`com_rendez_vous`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_RENDEZ_VOUS', columns: ['search'])]
class RendezVous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'rendezVouses')]
    #[ORM\JoinColumn(name: '`personnel`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?User $personnel = null;

    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: 'rendezVouses')]
    #[ORM\JoinColumn(name: '`projet`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?Projet $projet = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $strategieObtention = null;

    #[ORM\Column(name: '`date_debut`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: '`date_fin`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $statut = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $objectifSpecifique = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $personneRencontre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $dificulteRencontre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $objectifSuivant = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?string $pj = null;

    #[ORM\Column(name: '`montant_depense`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:RendezVous', 'Get:RendezVous'])]
    private ?int $montantDepense = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:DepouillementMarche'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPersonnel(): ?User
    {
        return $this->personnel;
    }

    public function setPersonnel(?User $personnel): static
    {
        $this->personnel = $personnel;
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

    public function getStrategieObtention(): ?string
    {
        return $this->strategieObtention;
    }

    public function setStrategieObtention(?string $strategieObtention): static
    {
        $this->strategieObtention = $strategieObtention;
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
                if ($convertedDate) break;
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
                if ($convertedDate) break;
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

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;
        $this->updateSearchField();
        return $this;
    }

    public function getObjectifSpecifique(): ?string
    {
        return $this->objectifSpecifique;
    }

    public function setObjectifSpecifique(?string $objectifSpecifique): static
    {
        $this->objectifSpecifique = $objectifSpecifique;
        $this->updateSearchField();
        return $this;
    }

    public function getPersonneRencontre(): ?string
    {
        return $this->personneRencontre;
    }

    public function setPersonneRencontre(?string $personneRencontre): static
    {
        $this->personneRencontre = $personneRencontre;
        $this->updateSearchField();
        return $this;
    }

    public function getDificulteRencontre(): ?string
    {
        return $this->dificulteRencontre;
    }

    public function setDificulteRencontre(?string $dificulteRencontre): static
    {
        $this->dificulteRencontre = $dificulteRencontre;
        $this->updateSearchField();
        return $this;
    }

    public function getObjectifSuivant(): ?string
    {
        return $this->objectifSuivant;
    }

    public function setObjectifSuivant(?string $objectifSuivant): static
    {
        $this->objectifSuivant = $objectifSuivant;
        $this->updateSearchField();
        return $this;
    }

    public function getPj(): ?string
    {
        return $this->pj;
    }

    public function setPj(?string $pj): static
    {
        $this->pj = $pj;
        $this->updateSearchField();
        return $this;
    }

    public function getMontantDepense(): ?int
    {
        return $this->montantDepense;
    }

    public function setMontantDepense(?int $montantDepense): static
    {
        $this->montantDepense = $montantDepense;
        $this->updateSearchField();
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
     * Met à jour le champ `search` en concaténant les champs pertinents.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search =
            ($this->objectifSpecifique ?? '') . ' <br/> ' .
            ($this->personneRencontre ?? '') . ' <br/> ' .
            ($this->dificulteRencontre ?? '') . ' <br/> ' .
            ($this->objectifSuivant ?? '') . ' <br/> ' .
            ($this->statut ?? '') . ' <br/> ' .
            ($this->strategieObtention ?? '') . ' <br/> ' .
            ($this->dateDebut ? $this->dateDebut->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateFin ? $this->dateFin->format('Y-m-d') : '') . ' <br/> ' .
            ($this->pj ?? '') . ' <br/> ' .
            ($this->montantDepense ?? '');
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
?>