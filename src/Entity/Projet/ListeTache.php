<?php

namespace App\Entity\Projet;

use App\Entity\Core\User;
use App\Repository\Projet\ListeTacheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ListeTacheRepository::class)]
#[ORM\Table(name: '`liste_tache`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_LISTE_TACHE', columns: ['search'])]
class ListeTache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:ModeleTache', 'Get:ModeleTache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_tache`', type: 'string', length: 300, nullable: true)]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache','GetCollection:Tache', 'Get:Tache',  'GetCollection:ModeleTache', 'Get:ModeleTache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?string $nomTache = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:ListeTache'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, liaisonListeTache>
     */
    #[ORM\OneToMany(targetEntity: liaisonListeTache::class, mappedBy: 'listeTache')]
    private Collection $liaisonListeTaches;


    #[ORM\Column(name: '`periodicite`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache', 'GetCollection:ModeleTache', 'Get:ModeleTache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?string $periodicite = null;

    #[ORM\ManyToOne(targetEntity: ModeleTache::class, inversedBy: 'listeTaches')]
    #[ORM\JoinColumn(name: '`modele`', referencedColumnName: '`id`', nullable: true)]
    private ?ModeleTache $modele = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'listeTaches')]
    #[ORM\JoinColumn(name: '`responsable`', referencedColumnName: '`id`', nullable: true)]
    private ?User $responsable = null;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'listeTache')]
    private Collection $taches; 

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:ListeTache', 'Get:ListeTache', 'GetCollection:ModeleTache', 'Get:ModeleTache', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?array $groupe = null;

    #[ORM\Column(name: '`is_all`', type: 'boolean', options: ["default" => false], nullable: false)]
    private ?bool $isAll = null;

    public function __construct()
    {
        $this->liaisonListeTaches = new ArrayCollection();
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomTache(): ?string
    {
        return $this->nomTache;
    }

    public function setNomTache(?string $nomTache): static
    {
        $this->nomTache = $nomTache;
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
     * Met à jour le champ `search` en combinant `username`, `email`, ..., et `about`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->nomTache;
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
     * @return Collection<int, liaisonListeTache>
     */
    public function getLiaisonListeTaches(): Collection
    {
        return $this->liaisonListeTaches;
    }

    public function addLiaisonListeTach(liaisonListeTache $liaisonListeTach): static
    {
        if (!$this->liaisonListeTaches->contains($liaisonListeTach)) {
            $this->liaisonListeTaches->add($liaisonListeTach);
            $liaisonListeTach->setListeTache($this);
        }

        return $this;
    }

    public function removeLiaisonListeTach(liaisonListeTache $liaisonListeTach): static
    {
        if ($this->liaisonListeTaches->removeElement($liaisonListeTach)) {
            // set the owning side to null (unless already changed)
            if ($liaisonListeTach->getListeTache() === $this) {
                $liaisonListeTach->setListeTache(null);
            }
        }

        return $this;
    }

    public function getPeriodicite(): ?string
    {
        return $this->periodicite;
    }

    public function setPeriodicite(?string $periodicite): static
    {
        $this->periodicite = $periodicite;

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

    public function getResponsable(): ?User
    {
        return $this->responsable;
    }

    public function setResponsable(?User $responsable): static
    {
        $this->responsable = $responsable;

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
            $tach->setListeTache($this);
        }

        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            // set the owning side to null (unless already changed)
            if ($tach->getListeTache() === $this) {
                $tach->setListeTache(null);
            }
        }

        return $this;
    }

    public function getGroupe(): ?array
    {
        return $this->groupe;
    }

    
    public function setGroupe(mixed $groupe): static
    {
        if ($groupe === '' || $groupe === 'null' || $groupe === null) {
            if ($this->groupe !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->groupe = null;
            }
        } elseif ($groupe == 0) {
            $this->groupe = NULL;
        } elseif (!is_array($groupe)) {
            $this->groupe = [$groupe];
        } else {
            $this->groupe = $groupe;
        }

        return $this;
    }

    public function getIsAll(): ?bool
    {
        return $this->isAll;
    }

    public function setAll(bool $isAll): static
    {
        $this->isAll = $isAll;

        return $this;
    }
}
