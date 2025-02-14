<?php

namespace App\Entity\Acct;

use App\Entity\Core\User;
use App\Entity\Projet\Projet;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Acct\EngagementRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EngagementRepository::class)]
#[ORM\Table(name: '`ca_engagement_facture`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_ENGANGEMENT', columns: ['search'])]
class Engagement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`IDENGAG_FAC`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?int $id = null;

    #[ORM\Column(name: '`NUMERO`', type: 'string', length: 255, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?string $idPieceFacture = null;

    #[ORM\Column(name: '`LIBELLE`', type: 'string', length: 255, nullable: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?string $libelle = null;

    #[ORM\Column(name: '`bon_parent`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 10)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?string $bonParent = null;

    #[ORM\Column(name: '`MNTTVA`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?int $mntTva = null;

    #[ORM\Column(name: '`MNTHT`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?int $mntHt = null;

    #[ORM\Column(name: '`MNTTTC`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?int $mntTtc = null;

    #[ORM\Column(name: '`MONTANTNAP`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?int $mntNap = null;

    #[ORM\Column(name: '`MONTANTPENAL`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?int $mntPenal = null;

    #[ORM\Column(name: '`MNTIR`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?int $mntIr = null;


    // #[ORM\Column(name: '`TYPEVENTE`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['PRODUIT', 'SERVICE', 'TRAVAUX', 'EKIOSQUE'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeVente = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'engagements')]
    #[ORM\JoinColumn(name: '`IDF`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?User $tier = null;

    // #[ORM\Column(name: '`TYPEACHAT`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['SPI', 'AG', 'SOUS TRAITANCE', 'Marchandise', 'Mission'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeAchat = null;


    #[ORM\Column(name: '`DATEACHAT`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Paiement', 'Get:Paiement'])]
    private ?\DateTimeInterface $dateAchat = null;

    // #[ORM\Column(name: '`STATUT`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['En cours', 'Paiement Effectif'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $statut = null;

    #[ORM\Column(name: '`PJ_FACTURE`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?string $pjFacture = null;

    // #[ORM\Column(name: '`MNT_TRANCH1`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $mntTranch1 = null;

    // #[ORM\Column(name: '`DATE_TRANCH1`', type: 'date', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?\DateTimeInterface $dateTranch1 = null;

    // #[ORM\Column(name: '`MNT_TRANCH2`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $mntTranch2 = null;

    // #[ORM\Column(name: '`DATE_TRANCH2`', type: 'date', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?\DateTimeInterface $dateTranch2 = null;

    // #[ORM\Column(name: '`MNT_TRANCH3`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $mntTranch3 = null;

    // #[ORM\Column(name: '`DATE_TRANCH3`', type: 'date', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?\DateTimeInterface $dateTranch3 = null;

    // #[ORM\Column(name: '`id`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $projet = null;

    // #[ORM\Column(name: '`projet_dcao`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $projetDcao = null;

    // #[ORM\Column(name: '`TYPEOPE`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['', 'fonctionnement', 'investissement', 'marchandise', 'service SPI', 'bancaire', 'charge RP', 'soumission marche', 'enregistrement', 'RH', 'divers', 'Décaissement Fournisseurs', 'personnels', 'credits', 'promesse aide', 'partenaires', 'autres', 'Paiement Editeur', 'Engagement Personnel', 'Patente', 'Enregistrement Contrat', 'Bail Commercail', 'mission', 'Frais Bancaires', 'Remboursement Emprunt', 'Caisse Verte', 'Quote Part Partenaire', 'Indemnité Administrateur', 'Dividendes Actionnaire', 'Caisse Verte Special', 'Risque Fiscale', 'Bon de Carburant', 'Achat Extra Spécial', 'Mission', 'Caution', ''], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeOpe = null;

    #[ORM\Column(name: '`motif`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?string $commentaire = null;

    // #[ORM\Column(name: '`TYPEACTION`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['', 'J AFB', 'J BCPME', 'J CAISSE', 'J CAS MINTP', 'Mouvement', 'J SGC'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeAction = null;

    // #[ORM\ManyToOne(targetEntity: Compte::class, inversedBy: 'engagements')]
    // #[ORM\JoinColumn(name: '`NumCpt`', referencedColumnName: '`NumCpt`', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?Compte $numcpt = null;


    // #[ORM\Column(name: '`age`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['ancien', 'recent'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 10)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $age = null;

    // #[ORM\Column(name: '`comptabiliser`', type: 'integer', nullable: false, options: ["default" => 0])]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $comptabiliser = null;

    // #[ORM\Column(name: '`TYPEENGAG`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Salaire Net', 'Charge Sociale', 'Charge Fiscale', 'Congés Payés', 'Prime & Commission', 'Autres'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeEngag = null;

    // #[ORM\Column(name: '`mission`', type: 'string', length: 255, nullable: true)]
    // #[Assert\NotBlank]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $mission = null;

    // #[ORM\Column(name: '`duree_evenement`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $dureeEvenement = null;

    // #[ORM\Column(name: '`statut_mission`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['En Cours', 'Paiement Effectif'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $statutMission = null;

    // #[ORM\Column(name: '`banque_frais`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['AFB', 'AFB 2', 'BCPME', 'SGC'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $banqueFrais = null;

    // #[ORM\Column(name: '`type_frais`', type: 'string', length: 255, nullable: true)]
    // #[Assert\Choice(choices: ['Frais Mensuel Ordinaire', 'Frais Etude Emprunt', 'Frais Mise en place Emprunt', 'Remboursement Emprunt', 'Frais Ajout Divers'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $typeFrais = null;

    // #[ORM\Column(name: '`Bon_Enprunt`', type: 'string', length: 255, nullable: true)]
    // #[Assert\NotBlank]
    // #[Assert\Length(max: 255)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?string $bonEnprunt = null;

    // #[ORM\Column(name: '`is_not_report`', type: 'string', length: 255, options: ["default" => 'OUI'], nullable: false)]
    // #[Assert\Choice(choices: ['OUI', 'NON'], message: 'The value is not the good one.')]
    // #[Assert\Length(max: 50)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?bool $isNotReport = null;

    // #[ORM\Column(name: '`CVGAC`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $cvGac = null;

    // #[ORM\Column(name: '`CVRecouvrement`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $CvRecouvrement = null;

    // #[ORM\Column(name: '`CVProduction`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $CvProduction = null;

    // #[ORM\Column(name: '`CVSoumission`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $CvSoumission = null;

    // #[ORM\Column(name: '`CVFonctionement`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $CvFonctionement = null;

    // #[ORM\Column(name: '`moi`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $moi = null;

    // #[ORM\Column(name: '`annee`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $annee = null;

    // #[ORM\Column(name: '`depense_non_conforme`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $depenseNonConforme = null;

    // #[ORM\Column(name: '`entree_non_conforme`', type: 'integer', nullable: true)]
    // #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    // private ?int $entreeNonConforme = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:Engagement'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;


    #[ORM\ManyToOne(targetEntity: Journal::class, inversedBy: 'engagements')]
    #[ORM\JoinColumn(name: '`journal`', referencedColumnName: '`idJnal`', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?Journal $journal = null;

    /**
     * @var Collection<int, Paiement>
     */
    #[ORM\OneToMany(targetEntity: Paiement::class, mappedBy: 'engagement')]
    private Collection $paiements;

    #[ORM\ManyToOne(targetEntity: Compte::class, inversedBy: 'engagements')]
    #[ORM\JoinColumn(name: '`typeOperation`', referencedColumnName: '`NumCpt`', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?Compte $typeOperation = null;

    #[ORM\ManyToOne(inversedBy: 'engagements')]
    #[ORM\JoinColumn(name: '`projet_id`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:Engagement', 'Get:Engagement'])]
    private ?Projet $projet = null;

    public function __construct()
    {
        $this->paiements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getIdPieceFacture(): ?string
    {
        return $this->idPieceFacture;
    }

    public function setIdPieceFacture(?string $idPieceFacture): self
    {
        $this->idPieceFacture = $idPieceFacture;
        $this->updateSearchField();
        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): self
    {
        $this->libelle = $libelle;
        $this->updateSearchField();
        return $this;
    }

    public function getBonParent(): ?string
    {
        return $this->bonParent;
    }

    public function setBonParent(?string $bonParent): self
    {
        $this->bonParent = $bonParent;
        $this->updateSearchField();
        return $this;
    }

    public function getMntTva(): ?int
    {
        return $this->mntTva;
    }

    public function setMntTva(null|string|int $mntTva): self
    {
        $this->mntTva = $this->sanitizeNumericValue($mntTva);
        $this->updateSearchField();
        return $this;
    }

    public function getMntHt(): ?int
    {
        return $this->mntHt;
    }

    public function setMntHt(null|string|int $mntHt): self
    {
        $this->mntHt = $this->sanitizeNumericValue($mntHt);
        $this->updateSearchField();
        return $this;
    }

    public function getMntTtc(): ?int
    {
        return $this->mntTtc;
    }

    public function setMntTtc(null|string|int $mntTtc): self
    {
        $this->mntTtc = $this->sanitizeNumericValue($mntTtc);
        $this->updateSearchField();
        return $this;
    }


    public function getMntIr(): ?int
    {
        return $this->mntIr;
    }

    public function setMntIr(null|string|int $mntIr): self
    {
        $this->mntIr = $this->sanitizeNumericValue($mntIr);
        $this->updateSearchField();
        return $this;
    }
    public function getMntNap(): ?int
    {
        return $this->mntNap;
    }
    public function setMntNap(null|string|int $mntNap): self
    {
        $this->mntNap = $this->sanitizeNumericValue($mntNap);
        $this->updateSearchField();
        return $this;
    }
    public function getMntPenal(): ?int
    {
        return $this->mntPenal;
    }

    public function setMntPenal(null|string|int $mntPenal): self
    {
        $this->mntPenal = $this->sanitizeNumericValue($mntPenal);
        $this->updateSearchField();
        return $this;
    }


    /**
     * Méthode privée pour gérer la conversion des valeurs numériques.
     */
    private function sanitizeNumericValue(null|string|int $value): ?int
    {
        if ($value === '' || $value === null) {
            return null;
        }

        if (is_numeric($value)) {
            return (int) $value;
        }

        throw new \InvalidArgumentException("Invalid value: must be an integer or null.");
    }


    // public function getTypeVente(): ?string
    // {
    //     return $this->typeVente;
    // }

    // public function setTypeVente(string $typeVente): static
    // {
    //     $this->typeVente = $typeVente;
    //     $this->updateSearchField();  // Mise à jour du champ search

    //     return $this;
    // }


    public function getTier(): ?User
    {
        return $this->tier;
    }

    public function setTier(?User $tier): self
    {
        $this->tier = $tier;
        return $this;
    }

    // public function getTypeAchat(): ?string
    // {
    //     return $this->typeAchat;
    // }

    // public function setTypeAchat(?string $typeAchat): self
    // {
    //     $this->typeAchat = $typeAchat;
    //     $this->updateSearchField();
    //     return $this;
    // }

    public function getDateAchat(): ?\DateTimeInterface
    {
        return $this->dateAchat;
    }
    public function setDateAchat(null|string|\DateTimeInterface $dateAchat): self
    {
        if ($dateAchat === null) {
            $this->dateAchat = null;
        } elseif (is_string($dateAchat)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateAchat);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateAchat : $dateAchat. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateAchat = $convertedDate;
        } elseif ($dateAchat instanceof \DateTimeInterface) {
            $this->dateAchat = new \DateTime($dateAchat->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateAchat est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    // public function getStatut(): ?string
    // {
    //     return $this->statut;
    // }

    // public function setStatut(?string $statut): self
    // {
    //     $this->statut = $statut;
    //     $this->updateSearchField();
    //     return $this;
    // }

    public function getPjFacture(): ?string
    {
        return $this->pjFacture;
    }

    public function setPjFacture(?string $pjFacture): self
    {
        $this->pjFacture = $pjFacture;
        $this->updateSearchField();
        return $this;
    }


    // public function getProjet(): ?int
    // {
    //     return $this->projet;
    // }

    // public function setProjet(?int $projet): self
    // {
    //     $this->projet = $projet;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getProjetDcao(): ?int
    // {
    //     return $this->projetDcao;
    // }

    // public function setProjetDcao(?int $projetDcao): self
    // {
    //     $this->projetDcao = $projetDcao;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getTypeOpe(): ?string
    // {
    //     return $this->typeOpe;
    // }

    // public function setTypeOpe(?string $typeOpe): self
    // {
    //     $this->typeOpe = $typeOpe;
    //     $this->updateSearchField();
    //     return $this;
    // }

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

    // public function getTypeAction(): ?string
    // {
    //     return $this->typeAction;
    // }

    // public function setTypeAction(?string $typeAction): self
    // {
    //     $this->typeAction = $typeAction;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getNumcpt(): ?Compte
    // {
    //     return $this->numcpt;
    // }

    // public function setNumcpt(?Compte $numcpt): self
    // {
    //     $this->numcpt = $numcpt;
    //     return $this;
    // }

    // public function getAge(): ?string
    // {
    //     return $this->age;
    // }

    // public function setAge(?string $age): self
    // {
    //     $this->age = $age;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getComptabiliser(): ?int
    // {
    //     return $this->comptabiliser;
    // }

    // public function setComptabiliser(?int $comptabiliser): self
    // {
    //     $this->comptabiliser = $comptabiliser;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getTypeEngag(): ?string
    // {
    //     return $this->typeEngag;
    // }

    // public function setTypeEngag(?string $typeEngag): self
    // {
    //     $this->typeEngag = $typeEngag;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getMission(): ?string
    // {
    //     return $this->mission;
    // }

    // public function setMission(?string $mission): self
    // {
    //     $this->mission = $mission;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getDureeEvenement(): ?int
    // {
    //     return $this->dureeEvenement;
    // }

    // public function setDureeEvenement(?int $dureeEvenement): self
    // {
    //     $this->dureeEvenement = $dureeEvenement;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getStatutMission(): ?string
    // {
    //     return $this->statutMission;
    // }

    // public function setStatutMission(?string $statutMission): self
    // {
    //     $this->statutMission = $statutMission;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getBanqueFrais(): ?string
    // {
    //     return $this->banqueFrais;
    // }

    // public function setBanqueFrais(?string $banqueFrais): self
    // {
    //     $this->banqueFrais = $banqueFrais;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getTypeFrais(): ?string
    // {
    //     return $this->typeFrais;
    // }

    // public function setTypeFrais(?string $typeFrais): self
    // {
    //     $this->typeFrais = $typeFrais;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getBonEnprunt(): ?string
    // {
    //     return $this->bonEnprunt;
    // }

    // public function setBonEnprunt(?string $bonEnprunt): self
    // {
    //     $this->bonEnprunt = $bonEnprunt;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getIsNotReport(): ?bool
    // {
    //     return $this->isNotReport;
    // }

    // public function setIsNotReport(?bool $isNotReport): self
    // {
    //     $this->isNotReport = $isNotReport;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getCvGac(): ?int
    // {
    //     return $this->cvGac;
    // }

    // public function setCvGac(?int $cvGac): self
    // {
    //     $this->cvGac = $cvGac;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getCvRecouvrement(): ?int
    // {
    //     return $this->CvRecouvrement;
    // }

    // public function setCvRecouvrement(?int $CvRecouvrement): self
    // {
    //     $this->CvRecouvrement = $CvRecouvrement;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getCvProduction(): ?int
    // {
    //     return $this->CvProduction;
    // }

    // public function setCvProduction(?int $CvProduction): self
    // {
    //     $this->CvProduction = $CvProduction;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getCvSoumission(): ?int
    // {
    //     return $this->CvSoumission;
    // }

    // public function setCvSoumission(?int $CvSoumission): self
    // {
    //     $this->CvSoumission = $CvSoumission;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getCvFonctionement(): ?int
    // {
    //     return $this->CvFonctionement;
    // }

    // public function setCvFonctionement(?int $CvFonctionement): self
    // {
    //     $this->CvFonctionement = $CvFonctionement;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getMoi(): ?int
    // {
    //     return $this->moi;
    // }

    // public function setMoi(?int $moi): self
    // {
    //     $this->moi = $moi;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getAnnee(): ?int
    // {
    //     return $this->annee;
    // }

    // public function setAnnee(?int $annee): self
    // {
    //     $this->annee = $annee;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getDepenseNonConforme(): ?int
    // {
    //     return $this->depenseNonConforme;
    // }

    // public function setDepenseNonConforme(?int $depenseNonConforme): self
    // {
    //     $this->depenseNonConforme = $depenseNonConforme;
    //     $this->updateSearchField();
    //     return $this;
    // }

    // public function getEntreeNonConforme(): ?int
    // {
    //     return $this->entreeNonConforme;
    // }

    // public function setEntreeNonConforme(?int $entreeNonConforme): self
    // {
    //     $this->entreeNonConforme = $entreeNonConforme;
    //     $this->updateSearchField();
    //     return $this;
    // }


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
            ($this->idPieceFacture ?? '') . ' <br/> ' .
            ($this->libelle ?? '') . ' <br/> ' .
            ($this->bonParent ?? '') . ' <br/> ' .
            ($this->mntTva ?? '') . ' <br/> ' .
            ($this->mntHt ?? '') . ' <br/> ' .
            ($this->mntTtc ?? '') . ' <br/> ' .
            ($this->mntIr ?? '') . ' <br/> ' .
            ($this->mntNap ?? '') . ' <br/> ' .
            ($this->mntPenal ?? '') . ' <br/> ' .
                // ($this->typeAchat ?? '') . ' <br/> ' .
                // ($this->typeVente ?? '') . ' <br/> ' .
            ($this->dateAchat ? $this->dateAchat->format('Y-m-d') : '') . ' <br/> ' .
                // ($this->statut ?? '') . ' <br/> ' .
            ($this->pjFacture ?? '') . ' <br/> ' .
                // ($this->projet ?? '') . ' <br/> ' .
                // ($this->projetDcao ?? '') . ' <br/> ' .
                // ($this->typeOpe ?? '') . ' <br/> ' .
            ($this->commentaire ?? '') . ' <br/> ';
        // ($this->typeAction ?? '') . ' <br/> ' .
        // ($this->age ?? '') . ' <br/> ' .
        // ($this->comptabiliser ?? '') . ' <br/> ' .
        // ($this->typeEngag ?? '') . ' <br/> ' .
        // ($this->mission ?? '') . ' <br/> ' .
        // ($this->dureeEvenement ?? '') . ' <br/> ' .
        // ($this->statutMission ?? '') . ' <br/> ' .
        // ($this->banqueFrais ?? '') . ' <br/> ' .
        // ($this->typeFrais ?? '') . ' <br/> ' .
        // ($this->bonEnprunt ?? '') . ' <br/> ' .
        // ($this->isNotReport ?? '') . ' <br/> ' .
        // ($this->cvGac ?? '') . ' <br/> ' .
        // ($this->CvRecouvrement ?? '') . ' <br/> ' .
        // ($this->CvProduction ?? '') . ' <br/> ' .
        // ($this->CvSoumission ?? '') . ' <br/> ' .
        // ($this->CvFonctionement ?? '') . ' <br/> ' .
        // ($this->moi ?? '') . ' <br/> ' .
        // ($this->annee ?? '') . ' <br/> ' .
        // ($this->depenseNonConforme ?? '') . ' <br/> ' .
        // ($this->entreeNonConforme ?? '');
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

    public function getJournal(): ?Journal
    {
        return $this->journal;
    }

    public function setJournal(?Journal $journal): static
    {
        $this->journal = $journal;

        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getPaiements(): Collection
    {
        return $this->paiements;
    }

    public function addPaiement(Paiement $paiement): static
    {
        if (!$this->paiements->contains($paiement)) {
            $this->paiements->add($paiement);
            $paiement->setEngagement($this);
        }

        return $this;
    }

    public function removePaiement(Paiement $paiement): static
    {
        if ($this->paiements->removeElement($paiement)) {
            // set the owning side to null (unless already changed)
            if ($paiement->getEngagement() === $this) {
                $paiement->setEngagement(null);
            }
        }

        return $this;
    }

    public function getTypeOperation(): ?Compte
    {
        return $this->typeOperation;
    }

    public function setTypeOperation(?Compte $typeOperation): static
    {
        $this->typeOperation = $typeOperation;

        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }
}
