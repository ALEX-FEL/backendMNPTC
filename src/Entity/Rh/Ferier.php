<?php

namespace App\Entity\Rh;

use App\Repository\Rh\FerierRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: FerierRepository::class)]
#[ORM\Table(name: '`rh_ferier`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_FERIER', columns: ['search'])]
class Ferier 
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_ferier`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?string $nomFerier = null;

    #[ORM\Column(name: '`jour_ferier`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?int $jourFerier = null;

    #[ORM\Column(name: '`mois`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?int $mois = null;

    #[ORM\Column(name: '`annee`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Ferier', 'Get:Ferier'])]
    private ?int $annee = null;
    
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomFerier(): ?string
    {
        return $this->nomFerier;
    }

    public function setNomFerier(?string $nomFerier): static
    {
        $this->nomFerier = $nomFerier;
        $this->updateSearchField();

        return $this;
    }

    public function getJourFerier(): ?int
    {
        return $this->jourFerier;
    }

    public function setJourFerier(?int $jourFerier): static
    {
        $this->jourFerier = $jourFerier;

        return $this;
    }

    public function getMois(): ?int
    {
        return $this->mois;
    }

    public function setMois(?int $mois): static
    {
        $this->mois = $mois;

        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(?int $annee): static
    {
        $this->annee = $annee;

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
            ($this->nomFerier ?? '');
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
