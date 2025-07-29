<?php

namespace App\Entity\Projet;

use App\Entity\Acct\Engagement;
use App\Entity\Core\User;
use App\Entity\Dcao\ProjetDcao;
use App\Entity\Projet\LivrableOnglet;
use App\Repository\Projet\LivrableRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\MaxDepth;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LivrableRepository::class)]
#[ORM\Table(name: '`projet_livrable`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_LIVRABLE', columns: ['search'])]
class Livrable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable','GetCollection:LivrableOnglet', 'Get:LivrableOnglet', 'GetCollection:LogAction', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: 'livrables')]
    #[ORM\JoinColumn(name: '`projet`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet'])]

    private ?Projet $projet = null;

    #[ORM\Column(name: '`nom_livrable`', type: 'string', length: 300, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable','GetCollection:LivrableOnglet', 'Get:LivrableOnglet', 'GetCollection:LogAction', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $nomLivrable = null;

    #[ORM\Column(name: '`date_debut`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: '`date_fin`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'livrables')]
    #[ORM\JoinColumn(name: '`auteur`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?User $responsable = null;


    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Actualite'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Actualite', 'Get:Actualite'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'livrable', orphanRemoval: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable'])]
    #[MaxDepth(1)] // Empêche la sérialisation infinie
    private Collection $taches;

    /**
     * @var Collection<int, ProjetDcao>
     */
    #[ORM\OneToMany(targetEntity: ProjetDcao::class, mappedBy: 'livrable')]
    private Collection $projetDcaos;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'livrable')]
    private Collection $engagements;

    /**
     * @var Collection<int, LivrableOnglet>
     */
    #[ORM\OneToMany(targetEntity: LivrableOnglet::class, mappedBy: 'id_livrable')]
    private Collection $livrableOnglets;

    #[ORM\ManyToOne(targetEntity: ModeleTache::class, inversedBy: 'livrables')]
    #[ORM\JoinColumn(name: '`modele`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?ModeleTache $modele = null;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
        $this->projetDcaos = new ArrayCollection();
        $this->engagements = new ArrayCollection();
        $this->livrableOnglets = new ArrayCollection();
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

    public function getNomLivrable(): ?string
    {
        return $this->nomLivrable;
    }

    public function setNomLivrable(string $nomLivrable): static
    {
        $this->nomLivrable = $nomLivrable;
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

    public function getResponsable(): ?User
    {
        return $this->responsable;
    }

    public function setResponsable(?User $responsable): static
    {
        $this->responsable = $responsable;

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
            ($this->nomLivrable ?? '') . ' <br/> ' .
            ($this->dateDebut ? $this->dateDebut->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateFin ? $this->dateFin->format('Y-m-d') : '');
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
     * @return Collection<int, Tache>
     */
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTach(Tache $tach): static
    {
        if (!$this->taches->contains($tach)) {
            $this->taches->add($tach);
            $tach->setLivrable($this);
        }

        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            // set the owning side to null (unless already changed)
            if ($tach->getLivrable() === $this) {
                $tach->setLivrable(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ProjetDcao>
     */
    public function getProjetDcaos(): Collection
    {
        return $this->projetDcaos;
    }

    public function addProjetDcao(ProjetDcao $projetDcao): static
    {
        if (!$this->projetDcaos->contains($projetDcao)) {
            $this->projetDcaos->add($projetDcao);
            $projetDcao->setLivrable($this);
        }

        return $this;
    }

    public function removeProjetDcao(ProjetDcao $projetDcao): static
    {
        if ($this->projetDcaos->removeElement($projetDcao)) {
            // set the owning side to null (unless already changed)
            if ($projetDcao->getLivrable() === $this) {
                $projetDcao->setLivrable(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Engagement>
     */
    public function getEngagements(): Collection
    {
        return $this->engagements;
    }

    public function addEngagement(Engagement $engagement): static
    {
        if (!$this->engagements->contains($engagement)) {
            $this->engagements->add($engagement);
            $engagement->setLivrable($this);
        }

        return $this;
    }

    public function removeEngagement(Engagement $engagement): static
    {
        if ($this->engagements->removeElement($engagement)) {
            // set the owning side to null (unless already changed)
            if ($engagement->getLivrable() === $this) {
                $engagement->setLivrable(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, LivrableOnglet>
     */
    public function getLivrableOnglets(): Collection
    {
        return $this->livrableOnglets;
    }

    public function addLivrableOnglet(LivrableOnglet $livrableOnglet): static
    {
        if (!$this->livrableOnglets->contains($livrableOnglet)) {
            $this->livrableOnglets->add($livrableOnglet);
            $livrableOnglet->setIdLivrable($this);
        }

        return $this;
    }

    public function removeLivrableOnglet(LivrableOnglet $livrableOnglet): static
    {
        if ($this->livrableOnglets->removeElement($livrableOnglet)) {
            // set the owning side to null (unless already changed)
            if ($livrableOnglet->getIdLivrable() === $this) {
                $livrableOnglet->setIdLivrable(null);
            }
        }

        return $this;
    }

    public function getModele(): ?ModeleTache
    {
        return $this->modele;
    }

    public function setModele(?ModeleTache $modele): static
    {
        $this->modele = $modele;

        return $this;
    }
}
