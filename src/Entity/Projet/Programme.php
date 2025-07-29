<?php

namespace App\Entity\Projet;

use App\Entity\Core\User;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use App\Repository\Projet\ProgrammeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProgrammeRepository::class)]
#[ORM\Table(name: '`programme`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_PROGRAMME', columns: ['search'])]
class Programme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Programme', 'Get:Programme', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $id = null;

    #[ORM\Column(name: '`nom_programme`', type: 'string', length: 100, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Programme', 'Get:Programme', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $nomProgramme = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'programmes')]
    #[ORM\JoinColumn(name: '`superviseur`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:Programme', 'Get:Programme'])]
    private ?User $superviseur = null;

    #[ORM\Column(name: '`budget`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Programme', 'Get:Programme', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $budget = null;

    #[ORM\Column(name: '`annee_fiscale`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Programme', 'Get:Programme', 'GetCollection:LogAction', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $anneeFiscale = null;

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

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'Programme')]
    private Collection $projets;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomProgramme(): ?string
    {
        return $this->nomProgramme;
    }

    public function setNomProgramme(string $nomProgramme): static
    {
        $this->nomProgramme = $nomProgramme;
        $this->updateSearchField();

        return $this;
    }

    public function getSuperviseur(): ?User
    {
        return $this->superviseur;
    }

    public function setSuperviseur(?User $superviseur): static
    {
        $this->superviseur = $superviseur;

        return $this;
    }

    public function getBudget(): ?int
    {
        return $this->budget;
    }

    public function setBudget(?int $budget): static
    {
        $this->budget = $budget;
        $this->updateSearchField();

        return $this;
    }

    public function getAnneeFiscale(): ?int
    {
        return $this->anneeFiscale;
    }

    public function setAnneeFiscale(int $anneeFiscale): static
    {
        $this->anneeFiscale = $anneeFiscale;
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
        $this->search =
            ($this->nomProgramme ?? '') . ' <br/> ' .
            ($this->budget ?? '') . ' <br/> ' .
            ($this->anneeFiscale ?? '');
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
     * @return Collection<int, Projet>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setProgramme($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getProgramme() === $this) {
                $projet->setProgramme(null);
            }
        }

        return $this;
    }
}
