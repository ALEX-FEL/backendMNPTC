<?php

namespace App\Entity\Acct;

use App\Entity\Core\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use App\Repository\Acct\PaiementRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: PaiementRepository::class)]
#[ORM\Table(name: '`ca_paiement`')]
#[ORM\HasLifecycleCallbacks]
class Paiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id_paiement`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement', 'GetCollection:LogAction'])]
    private ?int $id = null;

    #[ORM\Column(name: '`Numero_Bon`', type: 'string', length: 50, nullable: true)]
    #[Assert\Length(max: 10)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?string $numeroBon = null;

    #[ORM\Column(name: '`Montant`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement', 'GetCollection:LogAction'])]
    private ?int $montantPaiement = null;

    #[ORM\Column(name: '`date_operation`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?\DateTimeInterface $datePaiement = null;

    #[ORM\Column(name: '`Commentaire`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`attestation_paiement`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $pieceComptabilise = null;

    // #[ORM\Column(name: '`TYPEOPE`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Bon Engagement', 'Bon Recette'], message: 'The value for TYPEOPE type must be "Bon Engagement" or "Bon Recette".')]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    // private ?string $typeope = null;

    // #[ORM\Column(name: '`nbr_paiement`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    // private ?int $nbrPaiement = null;

    // #[ORM\Column(name: '`montant_total_paiement`', type: 'integer', nullable: false)]
    // #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    // private ?int $montantTotalPaiement = null;

    #[ORM\Column(name: '`Type`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['Dépense', 'Recette'], message: 'The value for TYPE is incorrect.')]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?string $type = null;

    // #[ORM\Column(name: '`comptabiliser`', type: 'integer', nullable: false, options: ["default" => 0])]
    // #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    // private ?int $comptabiliser = null;

    // #[ORM\Column(name: '`compte_mouv`', type: 'integer', nullable: false)]
    // #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    // private ?int $compteMouv = null;


    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Paiement'])]
    private ?bool $isDelete = false;


    #[ORM\Column(name: '`NUMERO`', type: 'string', length: 255, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?string $idPiecePaiement = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    #[ORM\ManyToOne(targetEntity: Journal::class, inversedBy: 'paiements')]
    #[ORM\JoinColumn(name: '`journal`', referencedColumnName: '`idJnal`', nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement'])]
    private ?Journal $journal = null;

    #[ORM\ManyToOne(targetEntity: Engagement::class, inversedBy: 'paiements')]
    #[ORM\JoinColumn(name: '`engagement`', referencedColumnName: '`IDENGAG_FAC`', nullable: true)]
    #[Groups(['GetCollection:Paiement', 'Get:Paiement', 'GetCollection:LogAction'])]
    private ?Engagement $engagement = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroBon(): ?string
    {
        return $this->numeroBon;
    }

    public function setNumeroBon(string $numeroBon): static
    {
        $this->numeroBon = $numeroBon;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }


    public function getMontantPaiement(): ?int
    {
        return $this->montantPaiement;
    }

    public function setMontantPaiement(?int $montantPaiement): static
    {
        $this->montantPaiement = $montantPaiement;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }

    public function getDatePaiement(): ?\DateTime
    {
        return $this->datePaiement;
    }

    public function setDatePaiement(null|string|\DateTimeInterface $datePaiement): self
    {
        if ($datePaiement === null) {
            $this->datePaiement = null;
        } elseif (is_string($datePaiement)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d', 'Y-m-d H:i:s'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $datePaiement);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour datePaiement : $datePaiement. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->datePaiement = $convertedDate;
        } elseif ($datePaiement instanceof \DateTimeInterface) {
            // Conversion explicite en \DateTime (au cas où c'est un \DateTimeImmutable)
            $this->datePaiement = new \DateTime($datePaiement->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de datePaiement est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField(); // Méthode existante
        return $this;
    }


    public function getIdPiecePaiement(): ?string
    {
        return $this->idPiecePaiement;
    }

    public function setIdPiecePaiement(?string $idPiecePaiement): self
    {
        $this->idPiecePaiement = $idPiecePaiement;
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
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }

    public function getPieceComptabilise(): ?string
    {
        return $this->pieceComptabilise;
    }

    public function setPieceComptabilise(?string $pieceComptabilise): static
    {
        $this->pieceComptabilise = $pieceComptabilise;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }



    // public function getTypeOpe(): ?string
    // {
    //     return $this->typeope;
    // }

    // public function setTypeOpe(?string $typeope): static
    // {
    //     $this->typeope = $typeope;
    //     $this->updateSearchField();  // Mise à jour du champ search
    //     return $this;
    // }

    // public function getNbrPaiement(): ?int
    // {
    //     return $this->nbrPaiement;
    // }

    // public function setNbrPaiement(?int $nbrPaiement): static
    // {
    //     $this->nbrPaiement = $nbrPaiement;
    //     $this->updateSearchField();  // Mise à jour du champ search
    //     return $this;
    // }

    // public function getMontantTotalPaiement(): ?int
    // {
    //     return $this->montantTotalPaiement;
    // }

    // public function setMontantTotalPaiement(int $montantTotalPaiement): static
    // {
    //     $this->montantTotalPaiement = $montantTotalPaiement;
    //     $this->updateSearchField();  // Mise à jour du champ search
    //     return $this;
    // }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }

    // public function getComptabiliser(): ?int
    // {
    //     return $this->comptabiliser;
    // }

    // public function setComptabiliser(int $comptabiliser): static
    // {
    //     $this->comptabiliser = $comptabiliser;
    //     $this->updateSearchField();  // Mise à jour du champ search
    //     return $this;
    // }

    // public function getCompteMouv(): ?int
    // {
    //     return $this->compteMouv;
    // }

    // public function setCompteMouv(int $compteMouv): static
    // {
    //     $this->compteMouv = $compteMouv;
    //     $this->updateSearchField();  // Mise à jour du champ search
    //     return $this;
    // }

    public function getIsDelete(): ?bool
    {
        return $this->isDelete;
    }

    public function setIsDelete(bool $isDelete): static
    {
        $this->isDelete = $isDelete;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        $this->updateSearchField();  // Mise à jour du champ search
        return $this;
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
    public function updateTimestamps(): void
    {
        if ($this->getCreatedAt() === null) {
            $this->setCreatedAt(new \DateTimeImmutable);
        }

        $this->setUpdatedAt(new \DateTimeImmutable);
    }

    /**
     * Met à jour le champ `search` en combinant plusieurs champs.
     */
    public function updateSearchField(): void
    {
        // Utilisation de <br/> pour séparer les valeurs
        $this->search = implode(' <br/> ', [
            $this->numeroBon ?? '',
            $this->montantPaie ?? '',
            $this->idPiecePaiement ?? '',
            $this->type ?? '',
            $this->datePaiement ? $this->datePaiement->format('Y-m-d') : ''  // Formater la datePaiement
        ]);
    }

    public function getJournal(): ?Journal
    {
        return $this->journal;
    }

    public function setJournal(?Journal $journal): static
    {
        $this->journal = $journal;

        return $this;
    }

    public function getEngagement(): ?Engagement
    {
        return $this->engagement;
    }

    public function setEngagement(?Engagement $engagement): static
    {
        $this->engagement = $engagement;

        return $this;
    }


}
