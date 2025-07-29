<?php

namespace App\Entity\Acct;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use App\Repository\Acct\JournalRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[ORM\Entity(repositoryClass: JournalRepository::class)]
#[ORM\Table(name: '`ca_journal`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['codeJnal'], errorPath: 'codeJnal', message: 'There is already a Journal with that name.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_NAME_JOURNAL', fields: ['codeJnal'])]
#[ORM\Index(name: 'IDX_SEARCH_JOURNAL', columns: ['search'])]
class Journal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`idJnal`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Journal', 'GetCollection:SoldeIni', 'Get:SoldeIni', 'Get:Journal', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`CodeJnal`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Journal', 'Get:Journal', 'GetCollection:SoldeIni', 'Get:SoldeIni', 'GetCollection:Engagement', 'GetCollection:LogAction', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement', 'GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $codeJnal = null;

    #[ORM\Column(name: '`Libelle`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Journal', 'Get:Journal', 'GetCollection:Engagement', 'GetCollection:LogAction', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement', 'GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $libelle = null;


    #[ORM\Column(name: '`justificatif`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Journal', 'Get:Journal'])]
    private ?string $justificatif = null;


    #[ORM\Column(name: '`Type_plan`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['Trésorerie', 'Achat', 'Vente', 'Général'], message: 'The value is not the good one.')]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Journal', 'Get:Journal', 'GetCollection:Paiement', 'Get:Paiement', 'GetCollection:Engagement', 'GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $type = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Journal'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Journal', 'Get:Journal'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Journal', 'Get:Journal'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'journal')]
    private Collection $engagements;

    /**
     * @var Collection<int, Recouvrement>
     */
    #[ORM\OneToMany(targetEntity: Recouvrement::class, mappedBy: 'journal')]
    private Collection $recouvrements;

    /**
     * @var Collection<int, Paiement>
     */
    #[ORM\OneToMany(targetEntity: Paiement::class, mappedBy: 'journal')]
    private Collection $paiements;

    /**
     * @var Collection<int, SoldeIni>
     */
    #[ORM\OneToMany(targetEntity: SoldeIni::class, mappedBy: 'journal')]
    private Collection $soldeInis;

    public function __construct()
    {
        $this->engagements = new ArrayCollection();
        $this->recouvrements = new ArrayCollection();
        $this->paiements = new ArrayCollection();
        $this->soldeInis = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getcodeJnal(): ?string
    {
        return $this->codeJnal;
    }

    public function setcodeJnal(string $codeJnal): static
    {
        $this->codeJnal = $codeJnal;
        $this->updateSearchField();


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

    public function getlibelle(): ?string
    {
        return $this->libelle;
    }

    public function setlibelle(string $libelle): static
    {
        $this->libelle = $libelle;
        $this->updateSearchField();


        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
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
        $this->search = $this->codeJnal . ' <br/> ' . ($this->libelle ?? '') . ' <br/> ' . ($this->type ?? '');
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
            $engagement->setJournal($this);
        }

        return $this;
    }

    public function removeEngagement(Engagement $engagement): static
    {
        if ($this->engagements->removeElement($engagement)) {
            // set the owning side to null (unless already changed)
            if ($engagement->getJournal() === $this) {
                $engagement->setJournal(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Recouvrement>
     */
    public function getRecouvrements(): Collection
    {
        return $this->recouvrements;
    }

    public function addRecouvrement(Recouvrement $recouvrement): static
    {
        if (!$this->recouvrements->contains($recouvrement)) {
            $this->recouvrements->add($recouvrement);
            $recouvrement->setJournal($this);
        }

        return $this;
    }

    public function removeRecouvrement(Recouvrement $recouvrement): static
    {
        if ($this->recouvrements->removeElement($recouvrement)) {
            // set the owning side to null (unless already changed)
            if ($recouvrement->getJournal() === $this) {
                $recouvrement->setJournal(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getEngage(): Collection
    {
        return $this->paiements;
    }

    public function addEngage(Paiement $paiements): static
    {
        if (!$this->paiements->contains($paiements)) {
            $this->paiements->add($paiements);
            $paiements->setJournal($this);
        }

        return $this;
    }

    public function removeEngage(Paiement $paiements): static
    {
        if ($this->paiements->removeElement($paiements)) {
            // set the owning side to null (unless already changed)
            if ($paiements->getJournal() === $this) {
                $paiements->setJournal(null);
            }
        }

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
            $soldeIni->setJournal($this);
        }

        return $this;
    }

    public function removeSoldeIni(SoldeIni $soldeIni): static
    {
        if ($this->soldeInis->removeElement($soldeIni)) {
            // set the owning side to null (unless already changed)
            if ($soldeIni->getJournal() === $this) {
                $soldeIni->setJournal(null);
            }
        }

        return $this;
    }

}
