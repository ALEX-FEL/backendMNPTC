<?php

namespace App\Entity\Projet;

use App\Repository\Projet\ModeleTacheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ModeleTacheRepository::class)]
#[ORM\Table(name: '`modele_tache`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_MODELE_TACHE', columns: ['search'])]
class ModeleTache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ModeleTache', 'Get:ModeleTache','GetCollection:ListeTache', 'Get:ListeTache', 'Get:Onglet', 'GetCollection:Onglet', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_modele`', type: 'string', length: 300, nullable: true)]
    #[Assert\Length(max: 300)]
    #[Groups(['GetCollection:ModeleTache', 'Get:ModeleTache', 'Get:Onglet', 'GetCollection:ListeTache', 'Get:ListeTache','GetCollection:Onglet', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?string $nomModele = null;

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
    #[ORM\OneToMany(targetEntity: liaisonListeTache::class, mappedBy: 'modeleTache')]
    private Collection $liaisonListeTaches;

    /**
     * @var Collection<int, Onglet>
     */
    #[ORM\OneToMany(targetEntity: Onglet::class, mappedBy: 'modele')]
    private Collection $onglets;

    /**
     * @var Collection<int, Livrable>
     */
    #[ORM\OneToMany(targetEntity: Livrable::class, mappedBy: 'modele')]
    private Collection $livrables;

    /**
     * @var Collection<int, ListeTache>
     */
    #[ORM\OneToMany(targetEntity: ListeTache::class, mappedBy: 'modele')]
    private Collection $listeTaches;

    public function __construct()
    {
        $this->liaisonListeTaches = new ArrayCollection();
        $this->onglets = new ArrayCollection();
        $this->livrables = new ArrayCollection();
        $this->listeTaches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomModele(): ?string
    {
        return $this->nomModele;
    }

    public function setNomModele(?string $nomModele): static
    {
        $this->nomModele = $nomModele;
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
        $this->search = $this->nomModele;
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
            $liaisonListeTach->setModeleTache($this);
        }

        return $this;
    }

    public function removeLiaisonListeTach(liaisonListeTache $liaisonListeTach): static
    {
        if ($this->liaisonListeTaches->removeElement($liaisonListeTach)) {
            // set the owning side to null (unless already changed)
            if ($liaisonListeTach->getModeleTache() === $this) {
                $liaisonListeTach->setModeleTache(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Onglet>
     */
    public function getOnglets(): Collection
    {
        return $this->onglets;
    }

    public function addOnglet(Onglet $onglet): static
    {
        if (!$this->onglets->contains($onglet)) {
            $this->onglets->add($onglet);
            $onglet->setModele($this);
        }

        return $this;
    }

    public function removeOnglet(Onglet $onglet): static
    {
        if ($this->onglets->removeElement($onglet)) {
            // set the owning side to null (unless already changed)
            if ($onglet->getModele() === $this) {
                $onglet->setModele(null);
            }
        }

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
            $livrable->setModele($this);
        }

        return $this;
    }

    public function removeLivrable(Livrable $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            // set the owning side to null (unless already changed)
            if ($livrable->getModele() === $this) {
                $livrable->setModele(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ListeTache>
     */
    public function getListeTaches(): Collection
    {
        return $this->listeTaches;
    }

    public function addListeTach(ListeTache $listeTach): static
    {
        if (!$this->listeTaches->contains($listeTach)) {
            $this->listeTaches->add($listeTach);
            $listeTach->setModele($this);
        }

        return $this;
    }

    public function removeListeTach(ListeTache $listeTach): static
    {
        if ($this->listeTaches->removeElement($listeTach)) {
            // set the owning side to null (unless already changed)
            if ($listeTach->getModele() === $this) {
                $listeTach->setModele(null);
            }
        }

        return $this;
    }
}