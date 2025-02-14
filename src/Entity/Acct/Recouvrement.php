<?php

namespace App\Entity\Acct;

use App\Entity\Core\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use App\Repository\Acct\RecouvrementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RecouvrementRepository::class)]
#[ORM\Table(name: '`ca_creance`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_ENGANGEMENT', columns: ['search'])]
class Recouvrement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`IDCREA`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $id = null;

    #[ORM\Column(name: '`NUMERO_FACTURE`', type: 'string', length: 255, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $idPieceFacture = null;

    #[ORM\Column(name: '`DATE_FACTURATION`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?\DateTimeInterface $dateFacturation = null;

    #[ORM\Column(name: '`DATE_PAIEMENT`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?\DateTimeInterface $datePaiement = null;

    #[ORM\Column(name: '`LIBELLE`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $libelle = null;

    #[ORM\Column(name: '`MONTANTNAP`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $montantNap = null;

    #[ORM\Column(name: '`MONTANTTVA`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $montantTva = null;

    #[ORM\Column(name: '`MONTANTIR`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $montantIr = null;

    #[ORM\Column(name: '`MONTANTHT`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $montantHt = null;

    #[ORM\Column(name: '`MONTANTPENAL`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $montantPenal = null;

    #[ORM\Column(name: '`TYPEVENTE`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'], message: 'The value is not the good one.')]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $typeVente = null;

    #[ORM\Column(name: '`PJ_FACTURE`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $pjFacture = null;

    // #[ORM\Column(name: '`NATURECREA`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Avance de démarrage', 'Production'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $natureCrea = null;

    #[ORM\Column(name: '`IDPROJ`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $idProj = null;

    // #[ORM\Column(name: '`certif_engagement`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $certifEngagement = null;

    // #[ORM\Column(name: '`OBJECTIFSEM`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $objectifSem = null;

    // #[ORM\Column(name: '`titre_creance`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $titreCreance = null;

    // #[ORM\Column(name: '`decharge_reception`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $dechargeReception = null;

    // #[ORM\Column(name: '`proces_verbal`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $procesVerbal = null;

    // #[ORM\Column(name: '`decharge_paiement`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $dechargePaiement = null;

    // #[ORM\Column(name: '`liquidation`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $liquidation = null;

    // #[ORM\Column(name: '`ordonnancement`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $ordonnancement = null;

    // #[ORM\Column(name: '`detail_validation`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $detailValidation = null;

    #[ORM\Column(name: '`STATUT`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['Règlement effectif', 'En cours', 'Litige', 'Litige résolu', 'Promesse de règlement', 'Contentieux', ''], message: 'The value is not the good one.')]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $statut = null;


    #[ORM\Column(name: '`motif`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $commentaire = null;

    // #[ORM\Column(name: '`taux_interet`', type: 'float', nullable: true)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?int $tauxInteret = null;

    // #[ORM\Column(name: '`duree`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?int $duree = null;

    // #[ORM\Column(name: '`type_emprunt`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Trésorerie', 'Préfinancement', 'Escompte', 'Ligne Budgétaire'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $typeEmprunt = null;



    // #[ORM\Column(name: '`TYPEOPE`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Créances', 'Emprunt'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $typeOpe = null;

    // #[ORM\Column(name: '`comptabiliser`', type: 'integer', nullable: false, options: ["default" => 0])]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $comptabiliser = null;

    // #[ORM\Column(name: '`is_not_report`', type: 'string', length: 255, nullable: false, options: ["default" => 'OUI'])]
    // #[Assert\Choice(choices: ['OUI', 'NON'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    // private ?string $isNotReport = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Recouvrement'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    #[ORM\ManyToOne(targetEntity: Journal::class, inversedBy: 'recouvrements')]
    #[ORM\JoinColumn(name: '`journal`', referencedColumnName: '`idJnal`', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?Journal $journal = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'recouvrements')]
    #[ORM\JoinColumn(name: '`tier`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?User $tiers = null;



    /**
     * @var Collection<int, LiaisonEtapeCreance>
     */
    // #[ORM\OneToMany(targetEntity: LiaisonEtapeCreance::class, mappedBy: 'creance', orphanRemoval: true)]
    // private Collection $etape;

    // public function __construct()
    // {
    //     $this->etape = new ArrayCollection();
    // }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPieceFacture(): ?string
    {
        return $this->idPieceFacture;
    }

    public function SetIdPieceFacture(string $idPieceFacture): static
    {
        $this->idPieceFacture = $idPieceFacture;
        $this->updateSearchField();

        return $this;
    }

    public function getDateFacturation(): ?\DateTimeInterface
    {
        return $this->dateFacturation;
    }

    public function setDateFacturation(null|string|\DateTimeInterface $dateFacturation): self
    {
        if ($dateFacturation === null) {
            $this->dateFacturation = null;
        } elseif (is_string($dateFacturation)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d', 'Y-m-d H:i:s'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateFacturation);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateFacturation : $dateFacturation. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateFacturation = $convertedDate;
        } elseif ($dateFacturation instanceof \DateTimeInterface) {
            // Conversion explicite en \DateTime (au cas où c'est DateTimeImmutable)
            $this->dateFacturation = new \DateTime($dateFacturation->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateFacturation est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField(); // Méthode supplémentaire
        return $this;
    }


    public function getDatePaiement(): ?\DateTimeInterface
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
            // Conversion explicite en \DateTime (au cas où c'est DateTimeImmutable)
            $this->datePaiement = new \DateTime($datePaiement->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de datePaiement est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField(); // Méthode supplémentaire
        return $this;
    }


    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantTva(): ?int
    {
        return $this->montantTva;
    }

    public function setMontantNap(int $montantTva): static
    {
        $this->montantTva = $montantTva;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantIr(): ?int
    {
        return $this->montantIr;
    }

    public function setMontantIr(int $montantIr): static
    {
        $this->montantIr = $montantIr;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantHt(): ?int
    {
        return $this->montantHt;
    }

    public function setMontantHt(int $montantHt): static
    {
        $this->montantHt = $montantHt;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantPenal(): ?int
    {
        return $this->montantPenal;
    }

    public function setMontantPenal(int $montantPenal): static
    {
        $this->montantPenal = $montantPenal;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeVente(): ?string
    {
        return $this->typeVente;
    }

    public function setTypeVente(string $typeVente): static
    {
        $this->typeVente = $typeVente;
        $this->updateSearchField();  // Mise à jour du champ search

        return $this;
    }

    public function getPjFacture(): ?string
    {
        return $this->pjFacture;
    }

    public function setPjFacture(string $pjFacture): static
    {
        $this->pjFacture = $pjFacture;
        $this->updateSearchField();  // Mise à jour du champ search

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): self
    {
        $this->commentaire = $commentaire;
        $this->updateSearchField();
        return $this;
    }

    // public function getNatureCrea(): ?string
    // {
    //     return $this->natureCrea;
    // }

    // public function setNATURECREA(?string $natureCrea): static
    // {
    //     $this->natureCrea = $natureCrea;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    public function getIdProj(): ?int
    {
        return $this->idProj;
    }

    public function setIDPROJ(int $idProj): static
    {
        $this->idProj = $idProj;

        return $this;
    }

    // public function getCertifEngagement(): ?string
    // {
    //     return $this->certifEngagement;
    // }

    // public function setCertifEngagement(?string $certifEngagement): static
    // {
    //     $this->certifEngagement = $certifEngagement;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getObjectSem(): ?string
    // {
    //     return $this->objectifSem;
    // }

    // public function setObjectifSem(?string $objectifSem): static
    // {
    //     $this->objectifSem = $objectifSem;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }
    // public function getTitreCreance(): ?string
    // {
    //     return $this->titreCreance;
    // }

    // public function setTitreCreance(?string $titreCreance): static
    // {
    //     $this->titreCreance = $titreCreance;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getDechargeReception(): ?string
    // {
    //     return $this->dechargeReception;
    // }

    // public function setDechargeReception(?string $dechargeReception): static
    // {
    //     $this->dechargeReception = $dechargeReception;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getProcesVerbal(): ?string
    // {
    //     return $this->procesVerbal;
    // }

    // public function setProcesVerbal(?string $procesVerbal): static
    // {
    //     $this->procesVerbal = $procesVerbal;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getDechargePaiement(): ?string
    // {
    //     return $this->dechargePaiement;
    // }

    // public function setDechargePaiement(?string $dechargePaiement): static
    // {
    //     $this->dechargePaiement = $dechargePaiement;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getLiquidation(): ?string
    // {
    //     return $this->liquidation;
    // }

    // public function setLiquidation(?string $liquidation): static
    // {
    //     $this->liquidation = $liquidation;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getOrdonnancement(): ?string
    // {
    //     return $this->ordonnancement;
    // }

    // public function setOrdonnancement(?string $ordonnancement): static
    // {
    //     $this->ordonnancement = $ordonnancement;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getDetailValidation(): ?string
    // {
    //     return $this->detailValidation;
    // }

    // public function setDetailValidation(?string $detailValidation): static
    // {
    //     $this->detailValidation = $detailValidation;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;
        $this->updateSearchField();  // Mise à jour du champ search

        return $this;
    }

    // public function getTauxInteret(): ?int
    // {
    //     return $this->tauxInteret;
    // }

    // public function setTauxInteret(?int $tauxInteret): static
    // {
    //     $this->tauxInteret = $tauxInteret;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getDuree(): ?int
    // {
    //     return $this->duree;
    // }

    // public function setDuree(?int $duree): static
    // {
    //     $this->duree = $duree;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getTypeEmprunt(): ?string
    // {
    //     return $this->typeEmprunt;
    // }

    // public function setTypeEmprunt(?string $typeEmprunt): static
    // {
    //     $this->typeEmprunt = $typeEmprunt;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getTypeOpe(): ?string
    // {
    //     return $this->typeOpe;
    // }

    // public function setTypeOpe(?string $typeOpe): static
    // {
    //     $this->typeOpe = $typeOpe;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getComptabiliser(): ?int
    // {
    //     return $this->comptabiliser;
    // }

    // public function setComptabiliser(?int $comptabiliser): static
    // {
    //     $this->comptabiliser = $comptabiliser;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }

    // public function getIsNotReport(): ?string
    // {
    //     return $this->isNotReport;
    // }

    // public function setIsNotReport(?string $isNotReport): static
    // {
    //     $this->isNotReport = $isNotReport;

    //     return $this;
    // }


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
            $this->idPieceFacture ?? '',
            $this->dateFacturation ? $this->dateFacturation->format('Y-m-d') : '',
            $this->datePaiement ? $this->datePaiement->format('Y-m-d') : '',
            $this->libelle ?? '',
            $this->montantNap ?? '',
            $this->montantTva ?? '',
            $this->montantIr ?? '',
            $this->montantHt ?? '',
            $this->montantPenal ?? '',
            $this->typeVente ?? '',
            $this->pjFacture ?? '',
            $this->statut ?? '',
            ($this->commentaire ?? '') . ' <br/> ',
            // $this->natureCrea ?? '',
            // $this->certifEngagement ?? '',
            // $this->objectifSem ?? '',
            // $this->titreCreance ?? '',
            // $this->dechargeReception ?? '',
            // $this->procesVerbal ?? '',
            // $this->dechargePaiement ?? '',
            // $this->liquidation ?? '',
            // $this->ordonnancement ?? '',
            // $this->detailValidation ?? '',
            // $this->tauxInteret ?? '',
            // $this->duree ?? '',
            // $this->typeEmprunt ?? '',
            // $this->typeOpe ?? '',
            // $this->comptabiliser ?? '',
        ]);
    }


    /**
     * @return Collection<int, LiaisonEtapeCreance>
     */
    // public function getEtape(): Collection
    // {
    //     return $this->etape;
    // }

    // public function addEtape(LiaisonEtapeCreance $etape): static
    // {
    //     if (!$this->etape->contains($etape)) {
    //         $this->etape->add($etape);
    //         $etape->setCreance($this);
    //     }

    //     return $this;
    // }

    // public function removeEtape(LiaisonEtapeCreance $etape): static
    // {
    //     if ($this->etape->removeElement($etape)) {
    //         // set the owning side to null (unless already changed)
    //         if ($etape->getCreance() === $this) {
    //             $etape->setCreance(null);
    //         }
    //     }

    //     return $this;
    // }

    public function getJournal(): ?Journal
    {
        return $this->journal;
    }

    public function setJournal(?Journal $journal): static
    {
        $this->journal = $journal;

        return $this;
    }

    public function getTiers(): ?User
    {
        return $this->tiers;
    }

    public function setTiers(?User $tiers): static
    {
        $this->tiers = $tiers;

        return $this;
    }
}
