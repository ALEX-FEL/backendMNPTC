<?php

namespace App\Entity\Projet;

use App\Repository\Projet\IndicateurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: IndicateurRepository::class)]
#[ORM\Table(name: '`projet_indicateur`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_INDICATEUR', columns: ['search'])]
class Indicateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TypePrestation::class, inversedBy: 'indicateurs')]
    #[ORM\JoinColumn(name: '`typePrestation`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]

    private ?TypePrestation $TypePrestation = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 250, nullable: true)]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?string $name = null;

    #[ORM\Column(name: '`categorie`', type: 'string', length: 300, nullable: true)]
    #[Assert\Choice(choices: ['Indicateurs Coûts', 'Indicateurs Délais', 'Indicateurs Qualités'], message: 'The value is incorrect.')]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:TypePrestation', 'Get:TypePrestation'])]
    private ?string $categorie = null;


    #[ORM\Column(name: '`valeur`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur', 'GetCollection:Projet', 'Get:Projet'])]
    private ?float $valeur = null;


    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Indicateur'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Indicateur', 'Get:Indicateur'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypePrestation(): ?TypePrestation
    {
        return $this->TypePrestation;
    }

    public function setTypePrestation(?TypePrestation $TypePrestation): static
    {
        $this->TypePrestation = $TypePrestation;
        $this->updateSearchField();

        return $this;
    }


    public function getValeur(): ?float
    {
        return $this->valeur;
    }

    public function setValeur(?float $valeur): static
    {
        $this->valeur = $valeur;
        $this->updateSearchField();

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?string $categorie): static
    {
        $this->categorie = $categorie;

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
            ($this->categorie ?? '') . ' <br/> ' .
            ($this->name ?? '') . ' <br/> ' .
            ($this->valeur ?? '');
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
