<?php

namespace App\Entity\Acct;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Acct\SoldeIniRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: SoldeIniRepository::class)]
#[ORM\Table(name: '`ca_solde_ini`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['numCpt', 'annee'], errorPath: 'compte', message: 'There is already a SOLDE for this year.')]
#[ORM\Index(name: 'IDX_ACCT_ID_ACCT_SOLDE', columns: ['numCpt'])]
class SoldeIni
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id_solde_ini`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Compte::class, inversedBy: 'compteSolde')]
    #[ORM\JoinColumn(name: '`NumCpt`', referencedColumnName: '`NumCpt`', nullable: true)]
    #[Groups(['GetCollection:Solde'])]
    private ?Compte $numCpt = null; // Type corrigé ici

    #[ORM\Column(name: '`initial_debit`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?int $initialDebit = null;

    #[ORM\Column(name: '`initial_credit`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?int $initialCredit = null;

    #[ORM\Column(name: '`annee`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?int $annee = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:SoldeIni'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    #[ORM\ManyToOne(targetEntity: Journal::class, inversedBy: 'soldeInis')]
    #[ORM\JoinColumn(name: '`journal`', referencedColumnName: '`idJnal`', nullable: true)]
    #[Groups(['GetCollection:SoldeIni', 'Get:SoldeIni'])]
    private ?Journal $journal = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumCpt(): ?Compte // Type corrigé ici
    {
        return $this->numCpt;
    }

    public function setNumCpt(?Compte $numCpt): static // Type corrigé ici
    {
        $this->numCpt = $numCpt;

        return $this;
    }

    public function getInitialDebit(): ?int
    {
        return $this->initialDebit;
    }

    public function setInitialDebit(int $initialDebit): static
    {
        $this->initialDebit = $initialDebit;
        $this->updateSearchField();

        return $this;
    }

    public function getInitialCredit(): ?int
    {
        return $this->initialCredit;
    }

    public function setInitialCredit(int $initialCredit): static
    {
        $this->initialCredit = $initialCredit;
        $this->updateSearchField();

        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(int $annee): static
    {
        $this->annee = $annee;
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
    public function updateTimestamps(): void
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
     * Met à jour le champ `search` en combinant `initialCredit`, `initialDebit`, et `annee`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search = $this->initialCredit . ' <br/> ' . ($this->initialDebit ?? '') . ' <br/> ' . ($this->annee ?? '');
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

    public function getJournal(): ?Journal
    {
        return $this->journal;
    }

    public function setJournal(?Journal $journal): static
    {
        $this->journal = $journal;

        return $this;
    }
}
