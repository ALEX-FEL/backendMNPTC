<?php

namespace App\Entity\Projet;

use App\Entity\Projet\LivrableOnglet;
use App\Repository\Projet\OngletRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: OngletRepository::class)]
#[ORM\Table(name: '`modele_onglet`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_ONGLET', columns: ['search'])]
class Onglet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:ModeleTache', 'Get:ModeleTache',  'GetCollection:Onglet', 'GetCollection:LogAction', 'Get:Onglet', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?int $id = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Projet','GetCollection:LivrableOnglet', 'Get:LivrableOnglet', 'Get:Projet','GetCollection:ModeleTache', 'Get:ModeleTache',  'GetCollection:Onglet', 'GetCollection:LogAction', 'Get:Onglet', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?string $name = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','GetCollection:LivrableOnglet', 'Get:LivrableOnglet', 'GetCollection:ModeleTache', 'Get:ModeleTache', 'GetCollection:Onglet', 'GetCollection:LogAction', 'Get:Onglet', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?array $champFormulaire = null;

    #[ORM\Column(name: '`type`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Projet', 'Get:Projet','GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:ModeleTache', 'Get:ModeleTache',  'GetCollection:Onglet', 'GetCollection:LogAction', 'Get:Onglet', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?string $type = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Onglet'])]
    private ?bool $isDelete = false; 

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Onglet', 'Get:Onglet'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Onglet', 'Get:Onglet'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;
 
    /**
     * @var Collection<int, LivrableOnglet>
     */
    #[ORM\OneToMany(targetEntity: LivrableOnglet::class, mappedBy: 'idOnglet')]
    private Collection $livrableOnglets;

    #[ORM\ManyToOne(inversedBy: 'onglets')]
    #[Groups(['GetCollection:Projet', 'Get:Projet', 'GetCollection:Onglet', 'GetCollection:LogAction', 'Get:Onglet', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?ModeleTache $modele = null;

    public function __construct()
    {
        $this->livrableOnglets = new ArrayCollection();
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

        return $this;
    }

    public function getChampFormulaire(): ?array
    {
        return $this->champFormulaire;
    }
    
    public function setChampFormulaire(mixed $champFormulaire): static
    {
        if ($champFormulaire === '' || $champFormulaire === 'null' || $champFormulaire === null) {
            if ($this->champFormulaire !== null) {  // Pour forcer Doctrine à voir un changement
                $this->champFormulaire = null;
            }
        } elseif ($champFormulaire == 0) {
            $this->champFormulaire = NULL;
        } elseif (!is_array($champFormulaire)) {
            $this->champFormulaire = [$champFormulaire];
        } else {
            $this->champFormulaire = $champFormulaire;
        }

        return $this;
    }



    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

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
            (is_array($this->champFormulaire) ? json_encode($this->champFormulaire) : ($this->champFormulaire ?? '')) . ' <br/> ' .
            ($this->type ?? '');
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
            $livrableOnglet->setIdOnglet($this);
        }

        return $this;
    }

    public function removeLivrableOnglet(LivrableOnglet $livrableOnglet): static
    {
        if ($this->livrableOnglets->removeElement($livrableOnglet)) {
            // set the owning side to null (unless already changed)
            if ($livrableOnglet->getIdOnglet() === $this) {
                $livrableOnglet->setIdOnglet(null);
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
