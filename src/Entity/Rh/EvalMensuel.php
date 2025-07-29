<?php

namespace App\Entity\Rh;

use App\Entity\Core\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Rh\EvalMensuelRepository;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: EvalMensuelRepository::class)]
#[ORM\Table(name: '`rh_eval_mensuel`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_EVALMENSUEL', columns: ['search'])]
class EvalMensuel
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'evalMensuels')]
    #[ORM\JoinColumn(name: '`personnel`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?User $personnel = null;

    #[ORM\Column(name: '`annee`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?int $annee = null;

    #[ORM\Column(name: '`mois`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?int $mois = null;

    #[ORM\Column(name: '`CP1`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CP1 = null;
    
    #[ORM\Column(name: '`CP2`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CP2 = null;
    
    #[ORM\Column(name: '`CP3`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CP3 = null;
    
    #[ORM\Column(name: '`CP4`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CP4 = null;
    
    #[ORM\Column(name: '`CC1`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CC1 = null;
    
    #[ORM\Column(name: '`CC2`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CC2 = null;
    
    #[ORM\Column(name: '`CC3`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CC3 = null;
    
    #[ORM\Column(name: '`CC4`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?float $CC4 = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:EvalMensuel', 'Get:EvalMensuel'])]
    private ?string $observation = null;
    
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

    public function getPersonnel(): ?User
    {
        return $this->personnel;
    }

    public function setPersonnel(?User $personnel): static
    {
        $this->personnel = $personnel;

        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(?int $annee): static
    {
        $this->annee = $annee;
        $this->updateSearchField();

        return $this;
    }

    public function getMois(): ?int
    {
        return $this->mois;
    }

    public function setMois(?int $mois): static
    {
        $this->mois = $mois;
        $this->updateSearchField();

        return $this;
    }

    public function getCP1(): ?float
    {
        return $this->CP1;
    }

    public function setCP1(?float $CP1): static
    {
        $this->CP1 = $CP1;

        return $this;
    }
    
    public function getCP2(): ?float
    {
        return $this->CP2;
    }

    public function setCP2(?float $CP2): static
    {
        $this->CP2 = $CP2;

        return $this;
    }
    
    public function getCP3(): ?float
    {
        return $this->CP3;
    }

    public function setCP3(?float $CP3): static
    {
        $this->CP3 = $CP3;

        return $this;
    }
    
    public function getCP4(): ?float
    {
        return $this->CP4;
    }

    public function setCP4(?float $CP4): static
    {
        $this->CP4 = $CP4;

        return $this;
    }
    
    public function getCC1(): ?float
    {
        return $this->CC1;
    }

    public function setCC1(?float $CC1): static
    {
        $this->CC1 = $CC1;

        return $this;
    }
    
    public function getCC2(): ?float
    {
        return $this->CC2;
    }

    public function setCC2(?float $CC2): static
    {
        $this->CC2 = $CC2;

        return $this;
    }
    
    public function getCC3(): ?float
    {
        return $this->CC3;
    }

    public function setCC3(?float $CC3): static
    {
        $this->CC3 = $CC3;

        return $this;
    }
    
    public function getCC4(): ?float
    {
        return $this->CC4;
    }

    public function setCC4(?float $CC4): static
    {
        $this->CC4 = $CC4;

        return $this;
    }
    

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;
        $this->updateSearchField();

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
            ($this->annee ?? '') . ' <br/> ' .
            ($this->mois ?? '') . ' <br/> ' .
            ($this->observation ?? '');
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
