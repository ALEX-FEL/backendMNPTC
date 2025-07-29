<?php

namespace App\Entity\Projet;

use App\Entity\Projet\Tache;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\Projet\DifficulteRencontreRepository;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DifficulteRencontreRepository::class)]
#[ORM\Table(name: '`tache_difficulte`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_PROJET', columns: ['search'])]
class DifficulteRencontre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:DifficulteRencontre', 'Get:DifficulteRencontre', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Tache::class, inversedBy: 'difficulteRencontres')]
    #[ORM\JoinColumn(name: '`tache`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:DifficulteRencontre', 'Get:DifficulteRencontre'])]
    private ?Tache $tache = null;

    #[ORM\Column(name: '`name`', type: 'string', length: 255, nullable: false)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:DifficulteRencontre', 'Get:DifficulteRencontre', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:LogAction'])]
    private ?string $name = null;


    #[ORM\Column(name: '`commentaire`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:DifficulteRencontre', 'Get:DifficulteRencontre', 'GetCollection:Tache', 'Get:Tache'])]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`is_solve`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['GetCollection:DifficulteRencontre', 'Get:DifficulteRencontre', 'GetCollection:Tache', 'Get:Tache'])]
    private ?bool $isSolve = null;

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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTache(): ?Tache
    {
        return $this->tache;
    }

    public function setTache(?Tache $tache): static
    {
        $this->tache = $tache;

        return $this;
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

    public function isSolve(): ?bool
    {
        return $this->isSolve;
    }

    public function setSolve(?bool $isSolve): static
    {
        $this->isSolve = $isSolve;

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
            ($this->commentaire ?? '');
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
