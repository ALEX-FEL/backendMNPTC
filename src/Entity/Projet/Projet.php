<?php

namespace App\Entity\Projet;


use App\Entity\Acct\Engagement;
use App\Entity\Com\RendezVous;
use App\Entity\Core\User;
use App\Entity\Forms\ListeForms;
use App\Entity\Rh\Permission;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Projet\ProjetRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
#[ORM\Table(name: '`gl_projet`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_PROJET', columns: ['search'])]


class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','Get:Notification','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms', 'GetCollection:barbillard', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier', 'GetCollection:PieceJointe', 'GetCollection:LogAction', 'Get:PieceJointe', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Engagement', 'Get:Engagement'])]
    private ?int $id = null;

    #[ORM\Column(name: '`NOMPROJ`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Projet', 'Get:Projet', 'Get:Notification','GetCollection:PieceJointe','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms','GetCollection:barbillard', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier',  'GetCollection:LogAction', 'Get:PieceJointe', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Engagement', 'Get:Engagement'])]
    private ?string $name = null;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'projet')]
    private Collection $engagements;

    #[ORM\Column(name: '`budget`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $budgetObjectif = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'projets')]
    #[ORM\JoinColumn(name: '`projet_associer`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?self $projetAssocier = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'projetAssocier')]
    private Collection $projets;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'client')]
    #[ORM\JoinColumn(name: '`client`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?User $client = null;

    #[ORM\Column(name: '`montant`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $montant = null;

    #[ORM\Column(name: '`date_debut`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: '`date_fin`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(name: '`ficheValidation`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $ficheValidation = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'projetsGestionnaire')]
    #[ORM\JoinColumn(name: '`gestionnaire`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?User $gestionnaire = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'projetDelegue')]
    #[ORM\JoinColumn(name: '`delegue`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?User $delegue = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'projetSuperviseur')]
    #[ORM\JoinColumn(name: '`superviseur`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?User $superviseur = null;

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
     * @var Collection<int, Livrable> 
     */
    #[ORM\OneToMany(targetEntity: Livrable::class, mappedBy: 'projet', orphanRemoval: true)]
    private Collection $livrables;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'projet', orphanRemoval: true)]
    private Collection $taches;


    #[ORM\ManyToOne(targetEntity: Indicateur::class, inversedBy: 'projets')]
    #[ORM\JoinColumn(name: '`indicateur`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?Indicateur $indicateur = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?Programme $Programme = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'ProjetDcao')]
    #[ORM\JoinColumn(name: '`marche_dcao`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:tache', 'Get:tache'])]
    private ?self $marcheDcao = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'marcheDcao')]
    private Collection $ProjetDcao;

    #[ORM\Column(nullable: true)]
    #[Groups(['GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $duree = null;

    #[ORM\Column(name: '`is_actif`', type: 'boolean', options: ["default" => true], nullable: false)]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?bool $isActif = true;

    #[ORM\Column(name: '`is_projet_dcao`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?bool $isProjetDCAO = false;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:Projet', 'Get:Projet'])]
    private ?array $gestionnaireDelegue = null;

    
    #[ORM\ManyToOne(targetEntity: GroupeTravail::class, inversedBy: 'projets')]
    #[ORM\JoinColumn(name: '`groupe_travail`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Projet', 'Get:Projet'])]
    private ?GroupeTravail $groupeTravail = null;

    /**
     * @var Collection<int, Permission>
     */
    #[ORM\OneToMany(targetEntity: Permission::class, mappedBy: 'projet')]
    private Collection $permissions;

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'projet')]
    private Collection $rendezVouses;

    /**
     * @var Collection<int, ListeForms>
     */
    #[ORM\OneToMany(targetEntity: ListeForms::class, mappedBy: 'projet')]
    private Collection $listeForms;



    public function __construct()
    {
        $this->engagements = new ArrayCollection();
        $this->projets = new ArrayCollection();
        $this->livrables = new ArrayCollection();
        $this->taches = new ArrayCollection();
        $this->ProjetDcao = new ArrayCollection();
        $this->permissions = new ArrayCollection();
        $this->rendezVouses = new ArrayCollection();
        $this->listeForms = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        $this->updateSearchField();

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
            $engagement->setProjet($this);
        }

        return $this;
    }

    public function removeEngagement(Engagement $engagement): static
    {
        if ($this->engagements->removeElement($engagement)) {
            // set the owning side to null (unless already changed)
            if ($engagement->getProjet() === $this) {
                $engagement->setProjet(null);
            }
        }

        return $this;
    }

    public function getBudgetObjectif(): ?int
    {
        return $this->budgetObjectif;
    }

    public function setBudgetObjectif(int $budgetObjectif): static
    {
        $this->budgetObjectif = $budgetObjectif;
        $this->updateSearchField();

        return $this;
    }

    public function getProjetAssocier(): ?self
    {
        return $this->projetAssocier;
    }

    public function setProjetAssocier(?self $projetAssocier): static
    {
        $this->projetAssocier = $projetAssocier;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(self $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setProjetAssocier($this);
        }

        return $this;
    }

    public function removeProjet(self $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getProjetAssocier() === $this) {
                $projet->setProjetAssocier(null);
            }
        }

        return $this;
    }

    public function getClient(): ?User
    {
        return $this->client;
    }

    public function setClient(?User $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function setMontant(int $montant): static
    {
        $this->montant = $montant;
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

    public function getFicheValidation(): ?string
    {
        return $this->ficheValidation;
    }

    public function setFicheValidation(?string $ficheValidation): static
    {
        $this->ficheValidation = $ficheValidation;
        $this->updateSearchField();

        return $this;
    }

    public function getGestionnaire(): ?User
    {
        return $this->gestionnaire;
    }

    public function setGestionnaire(?User $gestionnaire): static
    {
        $this->gestionnaire = $gestionnaire;

        return $this;
    }

    public function getDelegue(): ?User
    {
        return $this->delegue;
    }

    public function setDelegue(?User $delegue): static
    {
        $this->delegue = $delegue;

        return $this;
    }

    public function getSuperviseur(): ?User
    {
        return $this->superviseur;
    }

    public function setSuperviseur(?User $superviseur): static
    {
        $this->superviseur = $superviseur;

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
            ($this->budgetObjectif ?? '') . ' <br/> ' .
            ($this->montant ?? '') . ' <br/> ' .
            ($this->dateDebut ? $this->dateDebut->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateFin ? $this->dateFin->format('Y-m-d') : '') . ' <br/> ' .
            ($this->ficheValidation ?? '');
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
     * @return Collection<int, Livrable>
     */
    public function getLivrables(): Collection
    {
        return $this->livrables;
    }

    public function addLivrable(Livrable $livrable): static
    {
        if (!$this->livrables->contains($livrable)) {
            $this->livrables->add($livrable);
            $livrable->setProjet($this);
        }

        return $this;
    }

    public function removeLivrable(Livrable $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            // set the owning side to null (unless already changed)
            if ($livrable->getProjet() === $this) {
                $livrable->setProjet(null);
            }
        }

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
            $tach->setProjet($this);
        }

        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            // set the owning side to null (unless already changed)
            if ($tach->getProjet() === $this) {
                $tach->setProjet(null);
            }
        }

        return $this;
    }


    public function getIndicateur(): ?Indicateur
    {
        return $this->indicateur;
    }

    public function setIndicateur(?Indicateur $indicateur): static
    {
        $this->indicateur = $indicateur;

        return $this;
    }

    public function getProgramme(): ?Programme
    {
        return $this->Programme;
    }

    public function setProgramme(?Programme $Programme): static
    {
        $this->Programme = $Programme;

        return $this;
    }

    public function getMarcheDcao(): ?self
    {
        return $this->marcheDcao;
    }

    public function setMarcheDcao(?self $marcheDcao): static
    {
        $this->marcheDcao = $marcheDcao;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getProjetDcao(): Collection
    {
        return $this->ProjetDcao;
    }

    public function addProjetDcao(self $projetDcao): static
    {
        if (!$this->ProjetDcao->contains($projetDcao)) {
            $this->ProjetDcao->add($projetDcao);
            $projetDcao->setMarcheDcao($this);
        }

        return $this;
    }

    public function removeProjetDcao(self $projetDcao): static
    {
        if ($this->ProjetDcao->removeElement($projetDcao)) {
            // set the owning side to null (unless already changed)
            if ($projetDcao->getMarcheDcao() === $this) {
                $projetDcao->setMarcheDcao(null);
            }
        }

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(?int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function isActif(): ?bool
    {
        return $this->isActif;
    }

    public function setActif(bool $isActif): static
    {
        $this->isActif = $isActif;

        return $this;
    }

    public function isProjetDCAO(): ?bool
    {
        return $this->isProjetDCAO;
    }

    public function setProjetDCAO(?bool $isProjetDCAO): static
    {
        $this->isProjetDCAO = $isProjetDCAO;

        return $this;
    }

    public function getGestionnaireDelegue(): ?array
    {
        return $this->gestionnaireDelegue;
    }

    public function setGestionnaireDelegue(mixed $gestionnaireDelegue): static
    {
        if ($gestionnaireDelegue === '' || $gestionnaireDelegue === 'null' || $gestionnaireDelegue === null) {
            if ($this->gestionnaireDelegue !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->gestionnaireDelegue = null;
            }
        } elseif ($gestionnaireDelegue == 0) {
            $this->gestionnaireDelegue = NULL;
        } elseif (!is_array($gestionnaireDelegue)) {
            $this->gestionnaireDelegue = [$gestionnaireDelegue];
        } else {
            $this->gestionnaireDelegue = $gestionnaireDelegue;
        }

        return $this;
    }

    public function getGroupeTravail(): ?GroupeTravail
    {
        return $this->groupeTravail;
    }

    public function setGroupeTravail(?GroupeTravail $groupeTravail): static
    {
        $this->groupeTravail = $groupeTravail;

        return $this;
    }

    /**
     * @return Collection<int, Permission>
     */
    public function getPermissions(): Collection
    {
        return $this->permissions;
    }

    public function addPermission(Permission $permission): static
    {
        if (!$this->permissions->contains($permission)) {
            $this->permissions->add($permission);
            $permission->setProjet($this);
        }

        return $this;
    }

    public function removePermission(Permission $permission): static
    {
        if ($this->permissions->removeElement($permission)) {
            // set the owning side to null (unless already changed)
            if ($permission->getProjet() === $this) {
                $permission->setProjet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVouses(): Collection
    {
        return $this->rendezVouses;
    }

    public function addRendezVouse(RendezVous $rendezVouse): static
    {
        if (!$this->rendezVouses->contains($rendezVouse)) {
            $this->rendezVouses->add($rendezVouse);
            $rendezVouse->setProjet($this);
        }

        return $this;
    }

    public function removeRendezVouse(RendezVous $rendezVouse): static
    {
        if ($this->rendezVouses->removeElement($rendezVouse)) {
            // set the owning side to null (unless already changed)
            if ($rendezVouse->getProjet() === $this) {
                $rendezVouse->setProjet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ListeForms>
     */
    public function getListeForms(): Collection
    {
        return $this->listeForms;
    }

    public function addListeForm(ListeForms $listeForm): static
    {
        if (!$this->listeForms->contains($listeForm)) {
            $this->listeForms->add($listeForm);
            $listeForm->setProjet($this);
        }

        return $this;
    }

    public function removeListeForm(ListeForms $listeForm): static
    {
        if ($this->listeForms->removeElement($listeForm)) {
            // set the owning side to null (unless already changed)
            if ($listeForm->getProjet() === $this) {
                $listeForm->setProjet(null);
            }
        }

        return $this;
    }






}
