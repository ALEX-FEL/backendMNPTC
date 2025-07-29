<?php

namespace App\Entity\Dcao;

use App\Entity\Core\User;
use App\Entity\Projet\Livrable;
use App\Repository\Dcao\ProjetDcaoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProjetDcaoRepository::class)]
#[ORM\Table(name: '`dao_marche_valide`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_MARCHE_VALIDE', columns: ['search'])]
class ProjetDcao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche', 'GetCollection:Projet', 'Get:Projet'])]
    private ?int $id = null;

    #[ORM\Column(name: '`objet_marche`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:DepouillementMarche', 'Get:DepouillementMarche'])]
    private ?string $objetMarche = null;

    #[ORM\Column(name: '`nom_marche`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $nomMarche = null;

    #[ORM\Column(name: '`date_proposition`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateProposition = null;

    #[ORM\Column(name: '`date_validation`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateValidation = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'marcheValide')]
    #[ORM\JoinColumn(name: '`ancien_marche`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?self $ancienMarche = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'ancienMarche')]
    private Collection $marcheValide;

    #[ORM\Column(name: '`refer_marche`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao', 'GetCollection:Projet', 'Get:Projet'])]
    private ?string $referMarche = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'projetDcaos')]
    #[ORM\JoinColumn(name: '`client`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?User $client = null;

    #[ORM\Column(name: '`montant_ttc_previsionnel`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $montantTTCPrevisionnel = null;

    #[ORM\Column(name: '`type_appel_offres`', type: 'string', length: 50, nullable: true)]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $typeAppelOffres = null;

    #[ORM\Column(name: '`type_attribution`', type: 'string', length: 50, nullable: true)]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $typeAttribution = null;

    #[ORM\Column(name: '`date_depot_offre`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateDepotOffre = null;

    #[ORM\Column(name: '`date_depouillement_offre`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateDepouillementOffre = null;

    #[ORM\Column(name: '`montant_caution_soumission`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $montantCautionSoumission = null;

    #[ORM\Column(name: '`montant_achat_quittance`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $montantAchatQuittance = null;

    #[ORM\Column(name: '`cout_previsionnel_revision`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $coutPrevisionnelRevision = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'GroupementDcao')]
    #[ORM\JoinColumn(name: '`groupement`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?User $groupement = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'MandataireGroupementDcao')]
    #[ORM\JoinColumn(name: '`mandataireGroupement`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?User $mandataireGroupement = null;

    #[ORM\Column(name: '`statut_final_marche`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $statutFinalMarche = null;

    #[ORM\Column(name: '`budget_total_montage`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $budgetTotalMontage = null;

    #[ORM\Column(name: '`depense_totale`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $depenseTotale = null;

    #[ORM\Column(name: '`compte_exploitation`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $compteExploitation = null;

    #[ORM\Column(name: '`nombre_cv`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?int $nombreCv = null;

    #[ORM\Column(name: '`nombre_fiche_technique`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?int $nombreFicheTechnique = null;

    #[ORM\Column(name: '`type_offre_financiere`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $typeOffreFinanciere = null;

    #[ORM\Column(name: '`type_offre_technique`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $typeOffreTechnique = null;

    #[ORM\Column(name: '`ressource_externe_departement`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $ressourceExterneDepartement = null;

    #[ORM\Column(name: '`date_signature_attribution`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateSignatureAttribution = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'AdjudicataireDcao')]
    #[ORM\JoinColumn(name: '`id_adjudicataire`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?User $idAdjudicataire = null;

    #[ORM\Column(name: '`note_technique_adjudicataire`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $noteTechniqueAdjudicataire = null;

    #[ORM\Column(name: '`montant_ttc_adjudicataire`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $montantTtcAdjudicataire = null;

    #[ORM\Column(name: '`montant_ht_adjudicataire`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $montantHtAdjudicataire = null;

    #[ORM\Column(name: '`net_percevoir`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $netPercevoir = null;

    #[ORM\Column(name: '`irp`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $irp = null;

    #[ORM\Column(name: '`tva`', type: 'float', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?float $tva = null;

    #[ORM\Column(name: '`communique_attribution`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $communiqueAttribution = null;

    #[ORM\Column(name: '`decision_attribution`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $decisionAttribution = null;

    #[ORM\Column(name: '`notification_attribution`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $notificationAttribution = null;

    #[ORM\Column(name: '`dao_marche`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $daoMarche = null;

    #[ORM\Column(name: '`offre_technique`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $offreTechnique = null;

    #[ORM\Column(name: '`offre_financiere`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $offreFinanciere = null;

    #[ORM\Column(name: '`offre_administrative`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $offreAdministrative = null;

    #[ORM\Column(name: '`annee_debut`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?int $anneeDebut = null;

    #[ORM\Column(name: '`annee_fin`', type: 'integer', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?int $anneeFin = null;

    #[ORM\Column(name: '`date_transmission`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeInterface $dateTransmission = null;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:DepouillementMarche'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, DepouillementMarche>
     */
    #[ORM\OneToMany(targetEntity: DepouillementMarche::class, mappedBy: 'marcheValide')]
    private Collection $depouillementMarches;

    #[ORM\ManyToOne(inversedBy: 'projetDcaos')]
    private ?Livrable $livrable = null;


    #[ORM\Column(name: '`pv_depouillement`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:ProjetDcao', 'Get:ProjetDcao'])]
    private ?string $pvDepouillement = null;

    public function __construct()
    {
        $this->marcheValide = new ArrayCollection();
        $this->depouillementMarches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getObjetMarche(): ?string
    {
        return $this->objetMarche;
    }

    public function setObjetMarche(?string $objetMarche): static
    {
        $this->objetMarche = $objetMarche;
        $this->updateSearchField();

        return $this;
    }

    public function getNomMarche(): ?string
    {
        return $this->nomMarche;
    }

    public function setNomMarche(?string $nomMarche): static
    {
        $this->nomMarche = $nomMarche;
        $this->updateSearchField();

        return $this;
    }

    public function getDateProposition(): ?\DateTimeInterface
    {
        return $this->dateProposition;
    }

    public function setDateProposition(null|string|\DateTimeInterface $dateProposition): self
    {
        if ($dateProposition === null) {
            $this->dateProposition = null;
        } elseif (is_string($dateProposition)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateProposition);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateProposition : $dateProposition. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateProposition = $convertedDate;
        } elseif ($dateProposition instanceof \DateTimeInterface) {
            $this->dateProposition = new \DateTime($dateProposition->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateProposition est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getDateValidation(): ?\DateTimeInterface
    {
        return $this->dateValidation;
    }

    public function setDateValidation(null|string|\DateTimeInterface $dateValidation): self
    {
        if ($dateValidation === null) {
            $this->dateValidation = null;
        } elseif (is_string($dateValidation)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateValidation);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateValidation : $dateValidation. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateValidation = $convertedDate;
        } elseif ($dateValidation instanceof \DateTimeInterface) {
            $this->dateValidation = new \DateTime($dateValidation->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateValidation est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getAncienMarche(): ?self
    {
        return $this->ancienMarche;
    }

    public function setAncienMarche(?self $ancienMarche): static
    {
        $this->ancienMarche = $ancienMarche;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getMarcheValide(): Collection
    {
        return $this->marcheValide;
    }

    public function addMarcheValide(self $marcheValide): static
    {
        if (!$this->marcheValide->contains($marcheValide)) {
            $this->marcheValide->add($marcheValide);
            $marcheValide->setAncienMarche($this);
        }

        return $this;
    }

    public function removeMarcheValide(self $marcheValide): static
    {
        if ($this->marcheValide->removeElement($marcheValide)) {
            // set the owning side to null (unless already changed)
            if ($marcheValide->getAncienMarche() === $this) {
                $marcheValide->setAncienMarche(null);
            }
        }

        return $this;
    }

    public function getReferMarche(): ?string
    {
        return $this->referMarche;
    }

    public function setReferMarche(?string $referMarche): static
    {
        $this->referMarche = $referMarche;
        $this->updateSearchField();

        return $this;
    }

    public function getClient(): ?User
    {
        return $this->client;
    }

    public function setClient(?User $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getMontantTTCPrevisionnel(): ?float
    {
        return $this->montantTTCPrevisionnel;
    }

    public function setMontantTTCPrevisionnel(?float $montantTTCPrevisionnel): static
    {
        $this->montantTTCPrevisionnel = $montantTTCPrevisionnel;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeAppelOffres(): ?string
    {
        return $this->typeAppelOffres;
    }

    public function setTypeAppelOffres(?string $typeAppelOffres): static
    {
        $this->typeAppelOffres = $typeAppelOffres;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeAttribution(): ?string
    {
        return $this->typeAttribution;
    }

    public function setTypeAttribution(?string $typeAttribution): static
    {
        $this->typeAttribution = $typeAttribution;
        $this->updateSearchField();

        return $this;
    }

    public function getDateDepotOffre(): ?\DateTimeInterface
    {
        return $this->dateDepotOffre;
    }

    public function setDateDepotOffre(null|string|\DateTimeInterface $dateDepotOffre): self
    {
        if ($dateDepotOffre === null) {
            $this->dateDepotOffre = null;
        } elseif (is_string($dateDepotOffre)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateDepotOffre);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateDepotOffre : $dateDepotOffre. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateDepotOffre = $convertedDate;
        } elseif ($dateDepotOffre instanceof \DateTimeInterface) {
            $this->dateDepotOffre = new \DateTime($dateDepotOffre->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateDepotOffre est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }


    public function getDateDepouillementOffre(): ?\DateTimeInterface
    {
        return $this->dateDepouillementOffre;
    }

    public function setDateDepouillementOffre(null|string|\DateTimeInterface $dateDepouillementOffre): self
    {
        if ($dateDepouillementOffre === null) {
            $this->dateDepouillementOffre = null;
        } elseif (is_string($dateDepouillementOffre)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateDepouillementOffre);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateDepouillementOffre : $dateDepouillementOffre. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateDepouillementOffre = $convertedDate;
        } elseif ($dateDepouillementOffre instanceof \DateTimeInterface) {
            $this->dateDepouillementOffre = new \DateTime($dateDepouillementOffre->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateDepouillementOffre est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getMontantCautionSoumission(): ?float
    {
        return $this->montantCautionSoumission;
    }

    public function setMontantCautionSoumission(?float $montantCautionSoumission): static
    {
        $this->montantCautionSoumission = $montantCautionSoumission;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantAchatQuittance(): ?float
    {
        return $this->montantAchatQuittance;
    }

    public function setMontantAchatQuittance(?float $montantAchatQuittance): static
    {
        $this->montantAchatQuittance = $montantAchatQuittance;
        $this->updateSearchField();

        return $this;
    }

    public function getCoutPrevisionnelRevision(): ?float
    {
        return $this->coutPrevisionnelRevision;
    }

    public function setCoutPrevisionnelRevision(?float $coutPrevisionnelRevision): static
    {
        $this->coutPrevisionnelRevision = $coutPrevisionnelRevision;
        $this->updateSearchField();

        return $this;
    }

    public function getGroupement(): ?User
    {
        return $this->groupement;
    }

    public function setGroupement(?User $groupement): static
    {
        $this->groupement = $groupement;

        return $this;
    }

    public function getMandataireGroupement(): ?User
    {
        return $this->mandataireGroupement;
    }

    public function setMandataireGroupement(?User $mandataireGroupement): static
    {
        $this->mandataireGroupement = $mandataireGroupement;

        return $this;
    }

    public function getStatutFinalMarche(): ?string
    {
        return $this->statutFinalMarche;
    }

    public function setStatutFinalMarche(?string $statutFinalMarche): static
    {
        $this->statutFinalMarche = $statutFinalMarche;
        $this->updateSearchField();

        return $this;
    }

    public function getBudgetTotalMontage(): ?float
    {
        return $this->budgetTotalMontage;
    }

    public function setBudgetTotalMontage(?float $budgetTotalMontage): static
    {
        $this->budgetTotalMontage = $budgetTotalMontage;
        $this->updateSearchField();

        return $this;
    }

    public function getDepenseTotale(): ?float
    {
        return $this->depenseTotale;
    }

    public function setDepenseTotale(?float $depenseTotale): static
    {
        $this->depenseTotale = $depenseTotale;
        $this->updateSearchField();

        return $this;
    }

    public function getCompteExploitation(): ?string
    {
        return $this->compteExploitation;
    }

    public function setCompteExploitation(?string $compteExploitation): static
    {
        $this->compteExploitation = $compteExploitation;
        $this->updateSearchField();

        return $this;
    }

    public function getNombreCv(): ?int
    {
        return $this->nombreCv;
    }

    public function setNombreCv(?int $nombreCv): static
    {
        $this->nombreCv = $nombreCv;
        $this->updateSearchField();

        return $this;
    }

    public function getNombreFicheTechnique(): ?int
    {
        return $this->nombreFicheTechnique;
    }

    public function setNombreFicheTechnique(?int $nombreFicheTechnique): static
    {
        $this->nombreFicheTechnique = $nombreFicheTechnique;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeOffreFinanciere(): ?string
    {
        return $this->typeOffreFinanciere;
    }

    public function setTypeOffreFinanciere(?string $typeOffreFinanciere): static
    {
        $this->typeOffreFinanciere = $typeOffreFinanciere;
        $this->updateSearchField();

        return $this;
    }

    public function getTypeOffreTechnique(): ?string
    {
        return $this->typeOffreTechnique;
    }

    public function setTypeOffreTechnique(?string $typeOffreTechnique): static
    {
        $this->typeOffreTechnique = $typeOffreTechnique;
        $this->updateSearchField();

        return $this;
    }

    public function getRessourceExterneDepartement(): ?string
    {
        return $this->ressourceExterneDepartement;
    }

    public function setRessourceExterneDepartement(?string $ressourceExterneDepartement): static
    {
        $this->ressourceExterneDepartement = $ressourceExterneDepartement;
        $this->updateSearchField();

        return $this;
    }

    public function getDateSignatureAttribution(): ?\DateTimeInterface
    {
        return $this->dateSignatureAttribution;
    }

    public function setDateSignatureAttribution(null|string|\DateTimeInterface $dateSignatureAttribution): self
    {
        if ($dateSignatureAttribution === null) {
            $this->dateSignatureAttribution = null;
        } elseif (is_string($dateSignatureAttribution)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateSignatureAttribution);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateSignatureAttribution : $dateSignatureAttribution. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateSignatureAttribution = $convertedDate;
        } elseif ($dateSignatureAttribution instanceof \DateTimeInterface) {
            $this->dateSignatureAttribution = new \DateTime($dateSignatureAttribution->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateSignatureAttribution est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    public function getIdAdjudicataire(): ?User
    {
        return $this->idAdjudicataire;
    }

    public function setIdAdjudicataire(?User $idAdjudicataire): static
    {
        $this->idAdjudicataire = $idAdjudicataire;

        return $this;
    }

    public function getNoteTechniqueAdjudicataire(): ?float
    {
        return $this->noteTechniqueAdjudicataire;
    }

    public function setNoteTechniqueAdjudicataire(?float $noteTechniqueAdjudicataire): static
    {
        $this->noteTechniqueAdjudicataire = $noteTechniqueAdjudicataire;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantTtcAdjudicataire(): ?float
    {
        return $this->montantTtcAdjudicataire;
    }

    public function setMontantTtcAdjudicataire(?float $montantTtcAdjudicataire): static
    {
        $this->montantTtcAdjudicataire = $montantTtcAdjudicataire;
        $this->updateSearchField();

        return $this;
    }

    public function getMontantHtAdjudicataire(): ?float
    {
        return $this->montantHtAdjudicataire;
    }

    public function setMontantHtAdjudicataire(?float $montantHtAdjudicataire): static
    {
        $this->montantHtAdjudicataire = $montantHtAdjudicataire;
        $this->updateSearchField();

        return $this;
    }

    public function getNetPercevoir(): ?float
    {
        return $this->netPercevoir;
    }

    public function setNetPercevoir(?float $netPercevoir): static
    {
        $this->netPercevoir = $netPercevoir;
        $this->updateSearchField();

        return $this;
    }

    public function getIrp(): ?float
    {
        return $this->irp;
    }

    public function setIrp(?float $irp): static
    {
        $this->irp = $irp;
        $this->updateSearchField();

        return $this;
    }

    public function getTva(): ?float
    {
        return $this->tva;
    }

    public function setTva(?float $tva): static
    {
        $this->tva = $tva;
        $this->updateSearchField();

        return $this;
    }

    public function getCommuniqueAttribution(): ?string
    {
        return $this->communiqueAttribution;
    }

    public function setCommuniqueAttribution(?string $communiqueAttribution): static
    {
        $this->communiqueAttribution = $communiqueAttribution;
        $this->updateSearchField();

        return $this;
    }

    public function getDecisionAttribution(): ?string
    {
        return $this->decisionAttribution;
    }

    public function setDecisionAttribution(?string $decisionAttribution): static
    {
        $this->decisionAttribution = $decisionAttribution;
        $this->updateSearchField();

        return $this;
    }

    public function getNotificationAttribution(): ?string
    {
        return $this->notificationAttribution;
    }

    public function setNotificationAttribution(?string $notificationAttribution): static
    {
        $this->notificationAttribution = $notificationAttribution;
        $this->updateSearchField();

        return $this;
    }

    public function getDaoMarche(): ?string
    {
        return $this->daoMarche;
    }

    public function setDaoMarche(?string $daoMarche): static
    {
        $this->daoMarche = $daoMarche;
        $this->updateSearchField();

        return $this;
    }

    public function getOffreTechnique(): ?string
    {
        return $this->offreTechnique;
    }

    public function setOffreTechnique(?string $offreTechnique): static
    {
        $this->offreTechnique = $offreTechnique;
        $this->updateSearchField();

        return $this;
    }

    public function getOffreFinanciere(): ?string
    {
        return $this->offreFinanciere;
    }

    public function setOffreFinanciere(?string $offreFinanciere): static
    {
        $this->offreFinanciere = $offreFinanciere;
        $this->updateSearchField();

        return $this;
    }

    public function getOffreAdministrative(): ?string
    {
        return $this->offreAdministrative;
    }

    public function setOffreAdministrative(?string $offreAdministrative): static
    {
        $this->offreAdministrative = $offreAdministrative;
        $this->updateSearchField();

        return $this;
    }

    public function getAnneeDebut(): ?int
    {
        return $this->anneeDebut;
    }

    public function setAnneeDebut(?int $anneeDebut): static
    {
        $this->anneeDebut = $anneeDebut;
        $this->updateSearchField();

        return $this;
    }

    public function getAnneeFin(): ?int
    {
        return $this->anneeFin;
    }

    public function setAnneeFin(?int $anneeFin): static
    {
        $this->anneeFin = $anneeFin;
        $this->updateSearchField();

        return $this;
    }

    public function getDateTransmission(): ?\DateTimeInterface
    {
        return $this->dateTransmission;
    }

    public function setDateTransmission(null|string|\DateTimeInterface $dateTransmission): self
    {
        if ($dateTransmission === null) {
            $this->dateTransmission = null;
        } elseif (is_string($dateTransmission)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $dateTransmission);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour dateTransmission : $dateTransmission. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->dateTransmission = $convertedDate;
        } elseif ($dateTransmission instanceof \DateTimeInterface) {
            $this->dateTransmission = new \DateTime($dateTransmission->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de dateTransmission est invalide. Attendu : null, string ou \DateTimeInterface.");
        }

        $this->updateSearchField();
        return $this;
    }

    /**
     * @return Collection<int, DepouillementMarche>
     */
    public function getDepouillementMarches(): Collection
    {
        return $this->depouillementMarches;
    }

    public function addDepouillementMarch(DepouillementMarche $depouillementMarch): static
    {
        if (!$this->depouillementMarches->contains($depouillementMarch)) {
            $this->depouillementMarches->add($depouillementMarch);
            $depouillementMarch->setMarcheValide($this);
        }

        return $this;
    }

    public function removeDepouillementMarch(DepouillementMarche $depouillementMarch): static
    {
        if ($this->depouillementMarches->removeElement($depouillementMarch)) {
            // set the owning side to null (unless already changed)
            if ($depouillementMarch->getMarcheValide() === $this) {
                $depouillementMarch->setMarcheValide(null);
            }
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
     * Met à jour le champ `search` 
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        $this->search =
            ($this->objetMarche ?? '') . ' <br/> ' .
            ($this->nomMarche ?? '') . ' <br/> ' .
            ($this->referMarche ?? '') . ' <br/> ' .
            ($this->montantTTCPrevisionnel ?? '') . ' <br/> ' .
            ($this->typeAppelOffres ?? '') . ' <br/> ' .
            ($this->typeAttribution ?? '') . ' <br/> ' .
            ($this->dateDepotOffre ? $this->dateDepotOffre->format('Y-m-d') : '') . ' <br/> ' .
            ($this->dateDepouillementOffre ? $this->dateDepouillementOffre->format('Y-m-d') : '') . ' <br/> ' .
            ($this->montantCautionSoumission ?? '') . ' <br/> ' .
            ($this->montantAchatQuittance ?? '') . ' <br/> ' .
            ($this->coutPrevisionnelRevision ?? '') . ' <br/> ' .
            ($this->statutFinalMarche ?? '') . ' <br/> ' .
            ($this->budgetTotalMontage ?? '') . ' <br/> ' .
            ($this->depenseTotale ?? '') . ' <br/> ' .
            ($this->compteExploitation ?? '') . ' <br/> ' .
            ($this->nombreCv ?? '') . ' <br/> ' .
            ($this->nombreFicheTechnique ?? '') . ' <br/> ' .
            ($this->typeOffreFinanciere ?? '') . ' <br/> ' .
            ($this->typeOffreTechnique ?? '') . ' <br/> ' .
            ($this->ressourceExterneDepartement ?? '') . ' <br/> ' .
            ($this->dateSignatureAttribution ? $this->dateSignatureAttribution->format('Y-m-d') : '') . ' <br/> ' .
            ($this->noteTechniqueAdjudicataire ?? '') . ' <br/> ' .
            ($this->montantTtcAdjudicataire ?? '') . ' <br/> ' .
            ($this->montantHtAdjudicataire ?? '') . ' <br/> ' .
            ($this->netPercevoir ?? '') . ' <br/> ' .
            ($this->irp ?? '') . ' <br/> ' .
            ($this->tva ?? '') . ' <br/> ' .
            ($this->communiqueAttribution ?? '') . ' <br/> ' .
            ($this->decisionAttribution ?? '') . ' <br/> ' .
            ($this->notificationAttribution ?? '') . ' <br/> ' .
            ($this->daoMarche ?? '') . ' <br/> ' .
            ($this->offreTechnique ?? '') . ' <br/> ' .
            ($this->offreFinanciere ?? '') . ' <br/> ' .
            ($this->offreAdministrative ?? '') . ' <br/> ' .
            ($this->anneeDebut ?? '') . ' <br/> ' .
            ($this->anneeFin ?? '') . ' <br/> ' .
            ($this->dateTransmission ? $this->dateTransmission->format('Y-m-d') : '');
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

    public function getLivrable(): ?Livrable
    {
        return $this->livrable;
    }

    public function setLivrable(?Livrable $livrable): static
    {
        $this->livrable = $livrable;

        return $this;
    }

    public function getPvDepouillement(): ?string
    {
        return $this->pvDepouillement;
    }

    public function setPvDepouillement(?string $pvDepouillement): static
    {
        $this->pvDepouillement = $pvDepouillement;

        return $this;
    }
}
