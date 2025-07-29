<?php

namespace App\Entity\Com;

use App\Entity\Core\Departement;
use App\Entity\Core\User;
use App\Repository\Com\CourrierRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CourrierRepository::class)]
#[ORM\Table(name: '`com_courier`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_COURRIER', columns: ['search'])]
class Courrier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?int $id = null;

    #[ORM\Column(name: '`date_courriers`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?\DateTimeInterface $dateCourriers = null;

    #[ORM\Column(name: '`reference`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $reference = null;

    #[ORM\Column(name: '`num_ordre`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?int $numOrdre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $objet = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $type = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $origine = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $destinataire = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $commentaire = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $delaiTraitement = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $pj = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'courriers')]
    #[ORM\JoinColumn(name: '`responsable_traitement`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?User $responsableTraitement = null;

    #[ORM\ManyToOne(targetEntity: Departement::class, inversedBy: 'courriers')]
    #[ORM\JoinColumn(name: '`unite`', referencedColumnName: '`id_unite`', nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?Departement $unite = null;

    #[ORM\Column(name: '`date_traitement`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?\DateTimeInterface $dateTraitement = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Courrier', 'Get:Courrier'])]
    private ?string $refCourrierTraite = null;
    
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

    public function getDateCourriers(): ?\DateTimeInterface
    {
        return $this->dateCourriers;
    }

    public function setDateCourriers(null|string|\DateTimeInterface $dateCourriers): self
    {
        if ($dateCourriers === null) {
            $this->dateCourriers = null;
        } elseif (is_string($dateCourriers)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateCourriers);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de dateCourriers invalide pour dateCourriers : $dateCourriers. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateCourriers = $convertedDate;
        } elseif ($dateCourriers instanceof \DateTimeInterface) {
            $this->dateCourriers = new \DateTime($dateCourriers->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateCourriers est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference;
        $this->updateSearchField();

        return $this;
    }

    public function getNumOrdre(): ?int
    {
        return $this->numOrdre;
    }

    public function setNumOrdre(?int $numOrdre): static
    {
        $this->numOrdre = $numOrdre;

        return $this;
    }

    public function getObjet(): ?string
    {
        return $this->objet;
    }

    public function setObjet(?string $objet): static
    {
        $this->objet = $objet;
        $this->updateSearchField();

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        $this->updateSearchField();

        return $this;
    }

    public function getOrigine(): ?string
    {
        return $this->origine;
    }

    public function setOrigine(?string $origine): static
    {
        $this->origine = $origine;
        $this->updateSearchField();

        return $this;
    }

    public function getDestinataire(): ?string
    {
        return $this->destinataire;
    }

    public function setDestinataire(?string $destinataire): static
    {
        $this->destinataire = $destinataire;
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

    public function getDelaiTraitement(): ?string
    {
        return $this->delaiTraitement;
    }

    public function setDelaiTraitement(?string $delaiTraitement): static
    {
        $this->delaiTraitement = $delaiTraitement;

        return $this;
    }

    public function getPj(): ?string
    {
        return $this->pj;
    }

    public function setPj(?string $pj): static
    {
        $this->pj = $pj;
        $this->updateSearchField();

        return $this;
    }

    public function getResponsableTraitement(): ?User
    {
        return $this->responsableTraitement;
    }

    public function setResponsableTraitement(?User $responsableTraitement): static
    {
        $this->responsableTraitement = $responsableTraitement;

        return $this;
    }

    public function getUnite(): ?Departement
    {
        return $this->unite;
    }

    public function setUnite(?Departement $unite): static
    {
        $this->unite = $unite;

        return $this;
    }

    public function getDateTraitement(): ?\DateTimeInterface
    {
        return $this->dateTraitement;
    }

    
    public function setDateTraitement(null|string|\DateTimeInterface $dateTraitement): self
    {
        if ($dateTraitement === null) {
            $this->dateTraitement = null;
        } elseif (is_string($dateTraitement)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateTraitement);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de dateTraitement invalide pour dateTraitement : $dateTraitement. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateTraitement = $convertedDate;
        } elseif ($dateTraitement instanceof \DateTimeInterface) {
            $this->dateTraitement = new \DateTime($dateTraitement->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateTraitement est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getRefCourrierTraite(): ?string
    {
        return $this->refCourrierTraite;
    }

    public function setRefCourrierTraite(?string $refCourrierTraite): static
    {
        $this->refCourrierTraite = $refCourrierTraite;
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
            ($this->reference ?? '') . ' <br/> ' .
            ($this->objet ?? '') . ' <br/> ' .
            ($this->commentaire ?? '') . ' <br/> ' .
            ($this->type ?? '') . ' <br/> ' .
            ($this->refCourrierTraite ?? '') . ' <br/> ' .
            ($this->destinataire ?? '') . ' <br/> ' .
            ($this->origine ?? '') . ' <br/> ' .
            ($this->dateCourriers ? $this->dateCourriers->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateTraitement ? $this->dateTraitement->format('Y-m-d') : '') . ' <br/> ' .
            ($this->pj ?? '');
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
