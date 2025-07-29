<?php

namespace App\Entity\Acct;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Acct\EtapeCreanceRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EtapeCreanceRepository::class)]
#[ORM\Table(name: '`ETAPE_CREANCE`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_ETAPE_CREANCE', columns: ['search'])]
class EtapeCreance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`LIBELLE`', type: 'string', length: 255, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Compte', 'Get:Compte', 'GetCollection:LogAction'])]
    private ?string $libelle = null;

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
     * @var Collection<int, LiaisonEtapeCreance>
     */
    #[ORM\OneToMany(targetEntity: LiaisonEtapeCreance::class, mappedBy: 'etape')]
    private Collection $liaisonEtapeCreances;

    public function __construct()
    {
        $this->liaisonEtapeCreances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLIBELLE(): ?string
    {
        return $this->libelle;
    }

    public function setLIBELLE(?string $libelle): static
    {
        $this->libelle = $libelle;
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
        $this->search = $this->libelle;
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
     * @return Collection<int, LiaisonEtapeCreance>
     */
    public function getLiaisonEtapeCreances(): Collection
    {
        return $this->liaisonEtapeCreances;
    }

    public function addLiaisonEtapeCreance(LiaisonEtapeCreance $liaisonEtapeCreance): static
    {
        if (!$this->liaisonEtapeCreances->contains($liaisonEtapeCreance)) {
            $this->liaisonEtapeCreances->add($liaisonEtapeCreance);
            $liaisonEtapeCreance->setEtape($this);
        }

        return $this;
    }

    public function removeLiaisonEtapeCreance(LiaisonEtapeCreance $liaisonEtapeCreance): static
    {
        if ($this->liaisonEtapeCreances->removeElement($liaisonEtapeCreance)) {
            // set the owning side to null (unless already changed)
            if ($liaisonEtapeCreance->getEtape() === $this) {
                $liaisonEtapeCreance->setEtape(null);
            }
        }

        return $this;
    }
}
