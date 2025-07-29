<?php

namespace App\Entity\Dcao;

use App\Entity\Core\User;
use App\Repository\Dcao\DepouillementMarcheRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DepouillementMarcheRepository::class)]
#[ORM\Table(name: '`dao_depouillemnt`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_DEPOUILLEMENT', columns: ['search'])]
class DepouillementMarche
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ProjetDcao::class, inversedBy: 'depouillementMarches')]
    #[ORM\JoinColumn(name: '`marche_valide`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?ProjetDcao $marcheValide = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'depouillementMarches')]
    #[ORM\JoinColumn(name: '`soumissionnaire`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?User $soumissionnaire = null;

    #[ORM\Column(name: '`date_depouillement`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?\DateTimeInterface $dateDepouillement = null;

    #[ORM\Column(name: '`commentaire_offre`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?string $commentaireOffre = null;

    #[ORM\Column(name: '`note_technique`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?float $noteTechnique = null;

    #[ORM\Column(name: '`classement_technique`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?string $classementTechnique = null;

    #[ORM\Column(name: '`montant_ttc_rabais`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?int $montantTtcRabais = null;

    #[ORM\Column(name: '`montant_ht_rabais`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?float $montantHtRabais = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:DepouillementMarche'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarcheValide(): ?ProjetDcao
    {
        return $this->marcheValide;
    }

    public function setMarcheValide(?ProjetDcao $marcheValide): static
    {
        $this->marcheValide = $marcheValide;

        return $this;
    }

    public function getSoumissionnaire(): ?User
    {
        return $this->soumissionnaire;
    }

    public function setSoumissionnaire(?User $soumissionnaire): static
    {
        $this->soumissionnaire = $soumissionnaire;

        return $this;
    }

    public function getDateDepouillement(): ?\DateTimeInterface
    {
        return $this->dateDepouillement;
    }

    public function setDateDepouillement(null|string|\DateTimeInterface $dateDepouillement): self
    {
        if ($dateDepouillement === null) {
            $this->dateDepouillement = null;
        } elseif (is_string($dateDepouillement)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateDepouillement);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateDepouillement : $dateDepouillement. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateDepouillement = $convertedDate;
        } elseif ($dateDepouillement instanceof \DateTimeInterface) {
            $this->dateDepouillement = new \DateTime($dateDepouillement->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateDepouillement est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getCommentaireOffre(): ?string
    {
        return $this->commentaireOffre;
    }

    public function setCommentaireOffre(?string $commentaireOffre): static
    {
        $this->commentaireOffre = $commentaireOffre;
        $this->updateSearchField();

        return $this;
    }

    public function getNoteTechnique(): ?float
    {
        return $this->noteTechnique;
    }

    public function setNoteTechnique(?float $noteTechnique): static
    {
        $this->noteTechnique = $noteTechnique;
        $this->updateSearchField();

        return $this;
    }

    public function getClassementTechnique(): ?string
    {
        return $this->classementTechnique;
    }

    public function setClassementTechnique(?string $classementTechnique): static
    {
        $this->classementTechnique = $classementTechnique;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantTtcRabais(): ?int
    {
        return $this->montantTtcRabais;
    }

    public function setMontantTtcRabais(?int $montantTtcRabais): static
    {
        $this->montantTtcRabais = $montantTtcRabais;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantHtRabais(): ?float
    {
        return $this->montantHtRabais;
    }

    public function setMontantHtRabais(?float $montantHtRabais): static
    {
        $this->montantHtRabais = $montantHtRabais;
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
     * Met à jour le champ `search` 
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search =
            ($this->commentaireOffre ?? '') . ' <br/> ' .
            ($this->noteTechnique ?? '') . ' <br/> ' .
            ($this->montantHtRabais ?? '') . ' <br/> ' .
            ($this->dateDepouillement ? $this->dateDepouillement->format('Y-m-d') : '') . ' <br/> ' .
            ($this->montantTtcRabais ?? '');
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
