<?php 

namespace App\Entity\Projet;

use App\Entity\Projet\Livrable;
use App\Entity\Projet\Onglet;
use App\Repository\Projet\LivrableOngletRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping\UniqueConstraint;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: LivrableOngletRepository::class)]
#[ORM\Table(name: '`livrable_onglet`', uniqueConstraints: [
    new UniqueConstraint(name: 'uniq_livrable_onglet', columns: ['livrable', 'onglet'])
])]
#[UniqueEntity(
    fields: ['idLivrable', 'idOnglet'],
    message: 'Cette combinaison Livrable + Onglet existe déjà.'
)]
#[ORM\HasLifecycleCallbacks]
class LivrableOnglet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:LogAction', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Livrable::class, inversedBy: 'livrableOnglets')]
    #[ORM\JoinColumn(name: '`livrable`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:LogAction', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?Livrable $idLivrable = null;

    #[ORM\ManyToOne(targetEntity: Onglet::class, inversedBy: 'livrableOnglets')]
    #[ORM\JoinColumn(name: '`onglet`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:LogAction', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private ?Onglet $idOnglet = null;


    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['GetCollection:LivrableOnglet', 'Get:LivrableOnglet','GetCollection:LogAction', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Tache', 'Get:Tache'])]
    private  ?array $valeurFormulaire = null;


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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdLivrable(): ?Livrable
    {
        return $this->idLivrable;
    }

    public function setIdLivrable(?Livrable $idLivrable): static
    {
        $this->idLivrable = $idLivrable;

        return $this;
    }

    public function getIdOnglet(): ?Onglet
    {
        return $this->idOnglet;
    }

    public function setIdOnglet(?Onglet $idOnglet): static
    {
        $this->idOnglet = $idOnglet;

        return $this;
    }

    public function getValeurFormulaire(): array
    {
        return $this->valeurFormulaire;
    }

    public function setValeurFormulaire(mixed $valeurFormulaire): static
    {
        if ($valeurFormulaire === '' || $valeurFormulaire === 'null' || $valeurFormulaire === null) {
            if ($this->valeurFormulaire !== null) {  // Ajout de cette condition pour forcer Doctrine à voir un changement
                $this->valeurFormulaire = null;
            }
        } elseif ($valeurFormulaire == 0) {
            $this->valeurFormulaire = NULL;
        } elseif (!is_array($valeurFormulaire)) {
            $this->valeurFormulaire = [$valeurFormulaire];
        } else {
            $this->valeurFormulaire = $valeurFormulaire;
        }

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
        $this->search = (is_array($this->valeurFormulaire) ? json_encode($this->valeurFormulaire) : ($this->valeurFormulaire ?? ''));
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
