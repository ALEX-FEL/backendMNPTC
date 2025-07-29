<?php

namespace App\Entity\Acct;

use App\Entity\Core\UserCompte;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Acct\CompteRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CompteRepository::class)]
#[ORM\Table(name: '`plan_comptable`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_COMPTE', columns: ['search'])]
class Compte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`NumCpt`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:User', 'GetCollection:Virement', 'Get:Virement', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`CodeCpt`', type: 'integer', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:User', 'GetCollection:Virement', 'Get:Virement', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:LogAction'])]
    private ?string $codeCpt = null;

    #[ORM\Column(name: '`LibelleCpt`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:User', 'GetCollection:Virement', 'Get:Virement', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:LogAction'])]
    private ?string $libelleCpt = null;

    #[ORM\Column(name: '`classe`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:LogAction'])]
    private ?int $classe = null;

    #[ORM\Column(name: '`Commentaire`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Compte', 'Get:Compte'])]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`last_id`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Compte', 'Get:Compte'])]
    private ?string $lastID = null;

    #[ORM\Column(name: '`justificatif`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Compte', 'Get:Compte'])]
    private ?string $justificatif = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Compte'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Compte', 'Get:Compte'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Compte', 'Get:Compte'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, SoldeIni>
     */
    #[ORM\OneToMany(targetEntity: SoldeIni::class, mappedBy: 'NumCpt')]
    private Collection $soldeInis;

    /**
     * @var Collection<int, UserCompte>
     */
    #[ORM\OneToMany(targetEntity: UserCompte::class, mappedBy: 'compte')]
    private Collection $userComptes;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'typeOperation')]
    private Collection $engagements;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'compteDebite')]
    private Collection $compteDebite;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'compteCredite')]
    private Collection $compteCredite;

    public function __construct()
    {
        $this->soldeInis = new ArrayCollection();
        $this->userComptes = new ArrayCollection();
        $this->engagements = new ArrayCollection();
        $this->compteDebite = new ArrayCollection();
        $this->compteCredite = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeCpt(): ?int
    {
        return $this->codeCpt;
    }

    public function setCodeCpt(int $codeCpt): static
    {
        $this->codeCpt = $codeCpt;
        $this->updateSearchField();

        return $this;
    }

    public function getLastID(): ?int
    {
        return $this->lastID;
    }

    public function setLastID(int $lastID): static
    {
        $this->lastID = $lastID;
        return $this;
    }

    public function getLibelleCpt(): ?string
    {
        return $this->libelleCpt;
    }

    public function setLibelleCpt(string $libelleCpt): static
    {
        $this->libelleCpt = $libelleCpt;
        $this->updateSearchField();

        return $this;
    }

    public function getClasse(): ?int
    {
        return $this->classe;
    }

    public function setClasse(int $classe): static
    {
        $this->classe = $classe;

        return $this;
    }


    public function getJustificatif(): ?string
    {
        return $this->justificatif;
    }

    public function setJustificatif(string $justificatif): static
    {
        $this->justificatif = $justificatif;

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
        $this->search = $this->codeCpt . ' <br/> ' . ($this->libelleCpt ?? '') . ' <br/> ' . ($this->commentaire ?? '');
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
     * @return Collection<int, SoldeIni>
     */
    public function getSoldeInis(): Collection
    {
        return $this->soldeInis;
    }

    public function addSoldeIni(SoldeIni $soldeIni): static
    {
        if (!$this->soldeInis->contains($soldeIni)) {
            $this->soldeInis->add($soldeIni);
            $soldeIni->setNumCpt($this);
        }

        return $this;
    }

    public function removeSoldeIni(SoldeIni $soldeIni): static
    {
        if ($this->soldeInis->removeElement($soldeIni)) {
            // set the owning side to null (unless already changed)
            if ($soldeIni->getNumCpt() === $this) {
                $soldeIni->setNumCpt(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, UserCompte>
     */
    public function getUserComptes(): Collection
    {
        return $this->userComptes;
    }

    public function addEngagement(UserCompte $UserCompte): static
    {
        if (!$this->userComptes->contains($UserCompte)) {
            $this->userComptes->add($UserCompte);
            $UserCompte->setCompte($this);
        }

        return $this;
    }

    public function removeEngagement(UserCompte $UserCompte): static
    {
        if ($this->userComptes->removeElement($UserCompte)) {
            // set the owning side to null (unless already changed)
            if ($UserCompte->getCompte() === $this) {
                $UserCompte->setCompte(null);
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

    /**
     * @return Collection<int, Engagement>
     */
    public function getCompteDebite(): Collection
    {
        return $this->compteDebite;
    }

    public function addCompteDebite(Engagement $compteDebite): static
    {
        if (!$this->compteDebite->contains($compteDebite)) {
            $this->compteDebite->add($compteDebite);
            $compteDebite->setCompteDebite($this);
        }

        return $this;
    }

    public function removeCompteDebite(Engagement $compteDebite): static
    {
        if ($this->compteDebite->removeElement($compteDebite)) {
            // set the owning side to null (unless already changed)
            if ($compteDebite->getCompteDebite() === $this) {
                $compteDebite->setCompteDebite(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Engagement>
     */
    public function getCompteCredite(): Collection
    {
        return $this->compteCredite;
    }

    public function addCompteCredite(Engagement $compteCredite): static
    {
        if (!$this->compteCredite->contains($compteCredite)) {
            $this->compteCredite->add($compteCredite);
            $compteCredite->setCompteCredite($this);
        }

        return $this;
    }

    public function removeCompteCredite(Engagement $compteCredite): static
    {
        if ($this->compteCredite->removeElement($compteCredite)) {
            // set the owning side to null (unless already changed)
            if ($compteCredite->getCompteCredite() === $this) {
                $compteCredite->setCompteCredite(null);
            }
        }

        return $this;
    }
}
