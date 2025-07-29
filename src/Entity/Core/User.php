<?php

namespace App\Entity\Core;

use App\Entity\Acct\Engagement;
use App\Entity\Acct\Recouvrement;
use App\Entity\Com\Courrier;
use App\Entity\Com\RendezVous;
use App\Entity\Dcao\ProjetDcao;
use App\Entity\Dcao\DepouillementMarche;
use App\Entity\Projet\Actualite;
use App\Entity\Projet\Commentaire;
use App\Entity\Projet\ListeTache;
use App\Entity\Projet\Livrable;
use App\Entity\Projet\Programme;
use App\Entity\Projet\Projet;
use App\Entity\Projet\Tache;
use App\Entity\Rh\Abscence;
use App\Entity\Rh\EvalMensuel;
use App\Entity\Rh\Permission;
use App\Entity\Rh\Presence;
use App\Entity\Rh\ProgrammationConge;
use App\Entity\Rh\Reclamation;
use App\Entity\Rh\Sanction;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\UserRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\Ignore;
use Symfony\Component\Serializer\Annotation\MaxDepth;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`core_users`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['username'], errorPath: 'username', message: 'There is already a user with this username.')]
#[UniqueEntity(fields: ['email'], errorPath: 'email', message: 'There is already a user with this email.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_USERNAME_USER', fields: ['username'])]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_EMAIL_USER', fields: ['email'])]
#[ORM\Index(name: 'IDX_RESET_TOKEN_USER', columns: ['reset_token'])]
#[ORM\Index(name: 'IDX_SEARCH_USER', columns: ['search'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User','Get:Notification','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms','GetCollection:barbillard', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier', 'GetCollection:EvalMensuel','GetCollection:ProgrammationConge', 'GetCollection:Sanction', 'Get:Sanction','GetCollection:Reclamation', 'Get:Reclamation','Get:ProgrammationConge', 'GetCollection:Permission', 'Get:Permission','GetCollection:Presence','GetCollection:Abscence', 'Get:Abscence', 'Get:Presence','Get:EvalMensuel','Select:Membre', 'GetCollection:ListeTache', 'Get:ListeTache','GetCollection:DepouillementMarche', 'Get:DepouillementMarche', 'GetCollection:LogAction', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Actualite', 'Get:Actualite', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:Programme', 'Get:Programme', 'GetCollection:UserRole', 'Get:UserRole', 'Get:All', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Log', 'GetCollection:Engagement', 'GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?int $id = null;

    #[ORM\Column(name: '`username`', type: 'string', length: 100, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User', 'Get:All', 'GetCollection:Log'])]
    private ?string $username = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(['Get:User'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column(name: '`password`', type: 'string', length: 255, nullable: false)]
    private ?string $password = null;

    #[ORM\Column(name: '`email`', type: 'string', length: 100, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $email = null;

    #[ORM\Column(name: '`last_name`', type: 'string', length: 100, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User','Get:Notification','GetCollection:ListeForms', 'Get:ListeForms','GetCollection:ValeurChamp', 'Get:ValeurChamp','GetCollection:ChampForms', 'Get:ChampForms','GetCollection:barbillard', 'Get:barbillard','GetCollection:RendezVous', 'Get:RendezVous', 'GetCollection:Courrier', 'Get:Courrier', 'GetCollection:EvalMensuel','GetCollection:ProgrammationConge','GetCollection:Sanction', 'Get:Sanction', 'GetCollection:Reclamation', 'Get:Reclamation','Get:ProgrammationConge', 'Get:EvalMensuel','GetCollection:Permission','GetCollection:Abscence', 'Get:Abscence', 'GetCollection:Presence', 'Get:Presence','Get:Permission', 'Select:Membre', 'GetCollection:ListeTache', 'Get:ListeTache','GetCollection:DepouillementMarche', 'Get:DepouillementMarche', 'GetCollection:LogAction', 'GetCollection:Actualite', 'Get:Actualite', 'GetCollection:PieceJointe', 'Get:PieceJointe', 'GetCollection:Tache', 'Get:Tache', 'GetCollection:Livrable', 'Get:Livrable', 'GetCollection:Projet', 'Get:Projet', 'GetCollection:Programme', 'Get:Programme', 'GetCollection:UserRole', 'Get:UserRole', 'Get:All', 'GetCollection:Engagement', 'Get:Engagement', 'GetCollection:Engagement', 'GetCollection:Recouvrement', 'Get:Recouvrement'])]
    private ?string $lastName = null;

    #[ORM\Column(name: '`first_name`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $firstName = null;

    #[ORM\Column(name: '`phone`', type: 'string', length: 50, nullable: true)]
    #[Assert\Regex('/[0-9]/')]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $phone = null;

    #[ORM\Column(name: '`locale`', type: 'string', length: 2, nullable: true)]
    #[Assert\Choice(choices: ['fr', 'en'], message: 'The value for locale must be "fr" or "en".')]
    #[Assert\Length(max: 2)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $locale = null;

    #[ORM\Column(name: '`sexe`', type: 'string', length: 1, nullable: true)]
    #[Assert\Choice(choices: ['M', 'F'], message: 'The value for sexe must be "M" or "F".')]
    #[Assert\Length(max: 1)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $sexe = null;

    #[ORM\Column(name: '`avatar`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $avatar = null;

    #[ORM\Column(name: '`justificatif`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $justificatif = null;

    #[ORM\Column(name: '`cni`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $cni = null;

    #[ORM\Column(name: '`rib`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $rib = null;

    #[ORM\Column(name: '`about`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $about = null;

    #[ORM\Column(name: '`commentaire`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $commentaire = null;

    #[ORM\Column(name: '`qualite`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $qualite = null;

    #[ORM\Column(name: '`type_contrat`', type: 'string', length: 255, nullable: true)]
    #[Assert\Choice(choices: ['CDI', 'CDD', 'PRESTATAIRE', 'CONSULTANT', 'STAGIAIRE', 'FOURNISSEUR'], message: 'The value is incorrect.')]
    #[Assert\Length(max: 255)]
    private ?string $typeContrat = null;

    #[ORM\Column(name: '`code_compte`', type: 'integer', length: 6, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 6)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $codeCompte = null;

    #[ORM\Column(name: '`is_first_login`', type: 'boolean', options: ["default" => true], nullable: false)]
    private bool $isFirstLogin = true;

    #[ORM\Column(name: '`is_verified`', type: 'boolean', options: ["default" => true], nullable: false)]
    #[Groups(['Get:User'])]
    private bool $isVerified = true;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:User'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`ancienID`', type: 'integer', nullable: false)]
    private ?bool $ancienID = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    #[ORM\Column(name: '`reset_token`', type: 'string', length: 255, nullable: true)]
    private ?string $resetToken = null;

    #[ORM\Column(name: '`reset_token_expires_at`', type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $resetTokenExpiresAt = null;

    /**
     * @var Collection<int, UserRole>
     */
    #[ORM\OneToMany(targetEntity: UserRole::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $userRoles;

    /**
     * @var Collection<int, UserCompte>
     */
    #[ORM\OneToMany(targetEntity: UserCompte::class, mappedBy: 'user')]
    #[Groups(['Get:All'])]
    private Collection $UserComptes;

    /**
     * @var Collection<int, TableLog>
     */
    #[ORM\OneToMany(targetEntity: TableLog::class, mappedBy: 'modified_by')]
    private Collection $tableLogs;

    /**
     * @var Collection<int, Engagement>
     */
    #[ORM\OneToMany(targetEntity: Engagement::class, mappedBy: 'IDF')]
    private Collection $engagements;

    /**
     * @var Collection<int, Recouvrement>
     */
    #[ORM\OneToMany(targetEntity: Recouvrement::class, mappedBy: 'tiers')]
    private Collection $recouvrements;

    /**
     * @var Collection<int, Programme>
     */
    #[ORM\OneToMany(targetEntity: Programme::class, mappedBy: 'superviseur')]
    private Collection $programmes;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'client', orphanRemoval: true)]
    private Collection $projets;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'gestionnaire')]
    private Collection $projetsGestionnaire;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'delegue')]
    private Collection $projetDelegue;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'superviseur')]
    private Collection $projetSuperviseur;

    /**
     * @var Collection<int, Livrable>
     */
    #[ORM\OneToMany(targetEntity: Livrable::class, mappedBy: 'responsable', orphanRemoval: true)]
    private Collection $livrables;

    /**
     * @var Collection<int, Commentaire>
     */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'auteur')]
    private Collection $commentaires;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'responsable', orphanRemoval: true)]
    private Collection $taches;

    /**
     * @var Collection<int, Actualite>
     */
    #[ORM\OneToMany(targetEntity: Actualite::class, mappedBy: 'auteur')]
    private Collection $actualites;

    /**
     * @var Collection<int, LogAction>
     */
    #[Ignore]  // Ignore la relation dans la sérialisation
    #[ORM\OneToMany(targetEntity: LogAction::class, mappedBy: 'user')]
    private Collection $logActions;

    /**
     * @var Collection<int, ProjetDcao>
     */
    #[ORM\OneToMany(targetEntity: ProjetDcao::class, mappedBy: 'client')]
    private Collection $projetDcaos;

    /**
     * @var Collection<int, ProjetDcao>
     */
    #[ORM\OneToMany(targetEntity: ProjetDcao::class, mappedBy: 'groupement')]
    private Collection $GroupementDcao;

    /**
     * @var Collection<int, ProjetDcao>
     */
    #[ORM\OneToMany(targetEntity: ProjetDcao::class, mappedBy: 'mandataireGroupement')]
    private Collection $MandataireGroupementDcao;

    /**
     * @var Collection<int, ProjetDcao>
     */
    #[ORM\OneToMany(targetEntity: ProjetDcao::class, mappedBy: 'idAdjudicataire')]
    private Collection $AdjudicataireDcao;

    /**
     * @var Collection<int, DepouillementMarche>
     */
    #[ORM\OneToMany(targetEntity: DepouillementMarche::class, mappedBy: 'soumissionnaire')]
    private Collection $depouillementMarches;

    /**
     * @var Collection<int, ListeTache>
     */
    #[ORM\OneToMany(targetEntity: ListeTache::class, mappedBy: 'responsable')]
    private Collection $listeTaches;

    /**
     * @var Collection<int, Permission>
     */
    #[ORM\OneToMany(targetEntity: Permission::class, mappedBy: 'demandeur')]
    private Collection $permissions;

    /**
     * @var Collection<int, EvalMensuel>
     */
    #[ORM\OneToMany(targetEntity: EvalMensuel::class, mappedBy: 'personnel')]
    private Collection $evalMensuels;

    /**
     * @var Collection<int, Presence>
     */
    #[ORM\OneToMany(targetEntity: Presence::class, mappedBy: 'personnel')]
    private Collection $presences;

    /**
     * @var Collection<int, Abscence>
     */
    #[ORM\OneToMany(targetEntity: Abscence::class, mappedBy: 'personnel', orphanRemoval: true)]
    private Collection $abscences;

    /**
     * @var Collection<int, ProgrammationConge>
     */
    #[ORM\OneToMany(targetEntity: ProgrammationConge::class, mappedBy: 'personnel')]
    private Collection $programmationConges;

    /**
     * @var Collection<int, Reclamation>
     */
    #[ORM\OneToMany(targetEntity: Reclamation::class, mappedBy: 'personnel')]
    private Collection $reclamations;

    /**
     * @var Collection<int, Sanction>
     */
    #[ORM\OneToMany(targetEntity: Sanction::class, mappedBy: 'destinataire')]
    private Collection $sanctionsDestinataire;

    /**
     * @var Collection<int, Sanction>
     */
    #[ORM\OneToMany(targetEntity: Sanction::class, mappedBy: 'origine')]
    private Collection $sanctionsOrigine;

    /**
     * @var Collection<int, Courrier>
     */
    #[ORM\OneToMany(targetEntity: Courrier::class, mappedBy: 'responsableTraitement')]
    private Collection $courriers;

    /**
     * @var Collection<int, RendezVous>
     */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'personnel')]
    private Collection $rendezVouses;



    public function __construct()
    {
        $this->userRoles = new ArrayCollection();
        $this->UserComptes = new ArrayCollection();
        $this->tableLogs = new ArrayCollection();
        $this->engagements = new ArrayCollection();
        $this->recouvrements = new ArrayCollection();
        $this->programmes = new ArrayCollection();
        $this->projets = new ArrayCollection();
        $this->projetsGestionnaire = new ArrayCollection();
        $this->projetDelegue = new ArrayCollection();
        $this->projetSuperviseur = new ArrayCollection();
        $this->livrables = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
        $this->taches = new ArrayCollection();
        $this->actualites = new ArrayCollection();
        $this->logActions = new ArrayCollection();
        $this->projetDcaos = new ArrayCollection();
        $this->GroupementDcao = new ArrayCollection();
        $this->MandataireGroupementDcao = new ArrayCollection();
        $this->AdjudicataireDcao = new ArrayCollection();
        $this->depouillementMarches = new ArrayCollection();
        $this->listeTaches = new ArrayCollection();
        $this->permissions = new ArrayCollection();
        $this->evalMensuels = new ArrayCollection();
        $this->presences = new ArrayCollection();
        $this->abscences = new ArrayCollection();
        $this->programmationConges = new ArrayCollection();
        $this->reclamations = new ArrayCollection();
        $this->sanctionsDestinataire = new ArrayCollection();
        $this->sanctionsOrigine = new ArrayCollection();
        $this->courriers = new ArrayCollection();
        $this->rendezVouses = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getUsername();
    }

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getAncienID(): ?string
    {
        return $this->username;
    }

    public function setAncienID(?string $ancienID): static
    {
        $this->ancienID = $ancienID;
        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username;
        $this->updateSearchField();
        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(?array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('This value is not a valid email address');
        }

        $this->email = $email;
        $this->updateSearchField();
        return $this;
    }

    public function getFullName(): string
    {
        return $this->getFirstName() . ' ' . $this->getLastName();
    }

    public function getFullName2(): string
    {
        return $this->getLastName() . ' ' . $this->getFirstName();
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;
        $this->updateSearchField();
        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;
        $this->updateSearchField();
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        if ($phone !== null && !preg_match('/^[0-9]+$/', $phone)) {
            throw new \InvalidArgumentException('The phone number is not valid. It should contain only digits.');
        }

        $this->phone = $phone;
        $this->updateSearchField();
        return $this;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): static
    {
        if ($locale !== null && !in_array($locale, ['fr', 'en'], true)) {
            throw new \InvalidArgumentException('The value for locale must be "fr" or "en".');
        }

        $this->locale = $locale;
        $this->updateSearchField();
        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $sexe): static
    {
        if ($sexe !== null && !in_array($sexe, ['M', 'F'], true)) {
            throw new \InvalidArgumentException('The value for sexe must be "M" or "F".');
        }

        $this->sexe = $sexe;
        $this->updateSearchField();
        return $this;
    }

    public function getCodeCompte(): ?int
    {
        return $this->codeCompte;
    }

    public function setCodeCompte(?int $codeCompte): static
    {
        $this->codeCompte = $codeCompte;
        $this->updateSearchField();
        return $this;
    }

    public function getAbout(): ?string
    {
        return $this->about;
    }

    public function setAbout(?string $about): static
    {
        $this->about = $about;
        $this->updateSearchField();
        return $this;
    }


    public function getCni(): ?string
    {
        return $this->cni;
    }

    public function setCni(?string $cni): static
    {
        $this->cni = $cni;
        $this->updateSearchField();
        return $this;
    }

    public function getRib(): ?string
    {
        return $this->rib;
    }

    public function setRib(?string $rib): static
    {
        $this->rib = $rib;
        $this->updateSearchField();
        return $this;
    }

    public function getTypeContrat(): ?string
    {
        return $this->typeContrat;
    }

    public function setTypeContrat(?string $typeContrat): static
    {
        $this->typeContrat = $typeContrat;
        $this->updateSearchField();
        return $this;
    }

    public function getQualite(): ?string
    {
        return $this->qualite;
    }

    public function setQualite(?string $qualite): static
    {
        $this->qualite = $qualite;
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

    public function isFirstLogin(): bool
    {
        return $this->isFirstLogin;
    }

    public function getFirstLogin(): bool
    {
        return $this->isFirstLogin;
    }

    public function setFirstLogin(?bool $isFirstLogin): static
    {
        $this->isFirstLogin = $isFirstLogin;

        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function getVerified(): bool
    {
        return $this->isVerified;
    }

    public function setVerified(?bool $isVerified): static
    {
        $this->isVerified = $isVerified;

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
        $this->search = $this->username . ' <br/> ' . ($this->email ?? '') . ' <br/> ' . $this->lastName . ' <br/> ' . ($this->firstName ?? '') . ' <br/> ' . ($this->phone ?? '') . ' <br/> ' . ($this->locale ?? '') . ' <br/> ' . ($this->sexe ?? '') . ' <br/> ' . ($this->about ?? '') . ' <br/> ' . ($this->qualite ?? '') . ' <br/> ' . ($this->cni ?? '') . ' <br/> ' . ($this->rib ?? '') . ' <br/> ' . ($this->commentaire ?? '') . ' <br/> ' . ($this->typeContrat ?? '') . ' <br/> ' . ($this->avatar ?? '') . ' <br/> ' . ($this->codeCompte ?? '');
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

    public function getResetToken(): ?string
    {
        return $this->resetToken;
    }

    public function setResetToken(?string $resetToken): static
    {
        $this->resetToken = $resetToken;

        return $this;
    }

    public function getResetTokenExpiresAt(): ?\DateTimeInterface
    {
        return $this->resetTokenExpiresAt;
    }

    public function setResetTokenExpiresAt(?\DateTimeInterface $resetTokenExpiresAt): static
    {
        $this->resetTokenExpiresAt = $resetTokenExpiresAt;

        return $this;
    }

    /**
     * @return Collection<int, UserRole>
     */
    public function getUserRoles(): Collection
    {
        return $this->userRoles;
    }

    public function addUserRole(UserRole $userRole): static
    {
        if (!$this->userRoles->contains($userRole)) {
            $this->userRoles->add($userRole);
            $userRole->setUser($this);
        }

        return $this;
    }

    public function removeUserRole(UserRole $userRole): static
    {
        if ($this->userRoles->removeElement($userRole)) {
            // set the owning side to null (unless already changed)
            if ($userRole->getUser() === $this) {
                $userRole->setUser(null);
            }
        }

        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): static
    {
        $this->avatar = $avatar;
        $this->updateSearchField();
        return $this;
    }

    public function getJustificatif(): ?string
    {
        return $this->justificatif;
    }

    public function setJustificatif(?string $justificatif): static
    {
        $this->justificatif = $justificatif;
        return $this;
    }

    /**
     * @return Collection<int, UserCompte>
     */
    public function getUserComptes(): Collection
    {
        return $this->UserComptes;
    }

    public function addUserCompte(UserCompte $UserCompte): static
    {
        if (!$this->UserComptes->contains($UserCompte)) {
            $this->UserComptes->add($UserCompte);
            $UserCompte->setUser($this);
        }

        return $this;
    }

    public function removeUserCompte(UserCompte $UserCompte): static
    {
        if ($this->UserComptes->removeElement($UserCompte)) {
            // set the owning side to null (unless already changed)
            if ($UserCompte->getUser() === $this) {
                $UserCompte->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TableLog>
     */
    public function getTableLogs(): Collection
    {
        return $this->tableLogs;
    }

    public function addTableLog(TableLog $tableLog): static
    {
        if (!$this->tableLogs->contains($tableLog)) {
            $this->tableLogs->add($tableLog);
            $tableLog->setModifiedBy($this);
        }

        return $this;
    }

    public function removeTableLog(TableLog $tableLog): static
    {
        if ($this->tableLogs->removeElement($tableLog)) {
            // set the owning side to null (unless already changed)
            if ($tableLog->getModifiedBy() === $this) {
                $tableLog->setModifiedBy(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Engagement>
     */
    public function getEngagements(): Collection
    {
        return $this->engagements;
    }

    public function addEngagement(Engagement $engagement): static
    {
        if (!$this->engagements->contains($engagement)) {
            $this->engagements->add($engagement);
            $engagement->setTier($this);
        }

        return $this;
    }

    public function removeEngagement(Engagement $engagement): static
    {
        if ($this->engagements->removeElement($engagement)) {
            // set the owning side to null (unless already changed)
            if ($engagement->getTier() === $this) {
                $engagement->setTier(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Recouvrement>
     */
    public function getRecouvrements(): Collection
    {
        return $this->recouvrements;
    }

    public function addRecouvrement(Recouvrement $recouvrement): static
    {
        if (!$this->recouvrements->contains($recouvrement)) {
            $this->recouvrements->add($recouvrement);
            $recouvrement->setTiers($this);
        }

        return $this;
    }

    public function removeRecouvrement(Recouvrement $recouvrement): static
    {
        if ($this->recouvrements->removeElement($recouvrement)) {
            // set the owning side to null (unless already changed)
            if ($recouvrement->getTiers() === $this) {
                $recouvrement->setTiers(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Programme>
     */
    public function getProgrammes(): Collection
    {
        return $this->programmes;
    }

    public function addProgramme(Programme $programme): static
    {
        if (!$this->programmes->contains($programme)) {
            $this->programmes->add($programme);
            $programme->setSuperviseur($this);
        }

        return $this;
    }

    public function removeProgramme(Programme $programme): static
    {
        if ($this->programmes->removeElement($programme)) {
            // set the owning side to null (unless already changed)
            if ($programme->getSuperviseur() === $this) {
                $programme->setSuperviseur(null);
            }
        }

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
            $projet->setClient($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getClient() === $this) {
                $projet->setClient(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Projet>
     */
    public function getProjetsGestionnaire(): Collection
    {
        return $this->projetsGestionnaire;
    }

    public function addProjetsGestionnaire(Projet $projetsGestionnaire): static
    {
        if (!$this->projetsGestionnaire->contains($projetsGestionnaire)) {
            $this->projetsGestionnaire->add($projetsGestionnaire);
            $projetsGestionnaire->setGestionnaire($this);
        }

        return $this;
    }

    public function removeProjetsGestionnaire(Projet $projetsGestionnaire): static
    {
        if ($this->projetsGestionnaire->removeElement($projetsGestionnaire)) {
            // set the owning side to null (unless already changed)
            if ($projetsGestionnaire->getGestionnaire() === $this) {
                $projetsGestionnaire->setGestionnaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Projet>
     */
    public function getProjetDelegue(): Collection
    {
        return $this->projetDelegue;
    }

    public function addProjetDelegue(Projet $projetDelegue): static
    {
        if (!$this->projetDelegue->contains($projetDelegue)) {
            $this->projetDelegue->add($projetDelegue);
            $projetDelegue->setDelegue($this);
        }

        return $this;
    }

    public function removeProjetDelegue(Projet $projetDelegue): static
    {
        if ($this->projetDelegue->removeElement($projetDelegue)) {
            // set the owning side to null (unless already changed)
            if ($projetDelegue->getDelegue() === $this) {
                $projetDelegue->setDelegue(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Projet>
     */
    public function getProjetSuperviseur(): Collection
    {
        return $this->projetSuperviseur;
    }

    public function addProjetSuperviseur(Projet $projetSuperviseur): static
    {
        if (!$this->projetSuperviseur->contains($projetSuperviseur)) {
            $this->projetSuperviseur->add($projetSuperviseur);
            $projetSuperviseur->setSuperviseur($this);
        }

        return $this;
    }

    public function removeProjetSuperviseur(Projet $projetSuperviseur): static
    {
        if ($this->projetSuperviseur->removeElement($projetSuperviseur)) {
            // set the owning side to null (unless already changed)
            if ($projetSuperviseur->getSuperviseur() === $this) {
                $projetSuperviseur->setSuperviseur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Livrable>
     */
    public function getLivrables(): Collection
    {
        return $this->livrables;
    }

    public function addLivrable(Livrable $livrable): static
    {
        if (!$this->livrables->contains($livrable)) {
            $this->livrables->add($livrable);
            $livrable->setResponsable($this);
        }

        return $this;
    }

    public function removeLivrable(Livrable $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            // set the owning side to null (unless already changed)
            if ($livrable->getResponsable() === $this) {
                $livrable->setResponsable(null);
            }
        }

        return $this;
    }


    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setAuteur($this);
        }

        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            // set the owning side to null (unless already changed)
            if ($commentaire->getAuteur() === $this) {
                $commentaire->setAuteur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTach(Tache $tach): static
    {
        if (!$this->taches->contains($tach)) {
            $this->taches->add($tach);
            $tach->setResponsable($this);
        }

        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            // set the owning side to null (unless already changed)
            if ($tach->getResponsable() === $this) {
                $tach->setResponsable(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Actualite>
     */
    public function getActualites(): Collection
    {
        return $this->actualites;
    }

    public function addActualite(Actualite $actualite): static
    {
        if (!$this->actualites->contains($actualite)) {
            $this->actualites->add($actualite);
            $actualite->setAuteur($this);
        }

        return $this;
    }

    public function removeActualite(Actualite $actualite): static
    {
        if ($this->actualites->removeElement($actualite)) {
            // set the owning side to null (unless already changed)
            if ($actualite->getAuteur() === $this) {
                $actualite->setAuteur(null);
            }
        }

        return $this;
    }

    // Optionnel : si vous ne voulez pas de `logActions` dans le setter/getter
    public function getLogActions(): Collection
    {
        return $this->logActions;
    }

    public function setLogActions(Collection $logActions): void
    {
        $this->logActions = $logActions;
    }

    // /**
    //  * @return Collection<int, LogAction>
    //  */
    // public function getLogActions(): Collection
    // {
    //     return $this->logActions;
    // }

    // public function addLogAction(LogAction $logAction): static
    // {
    //     if (!$this->logActions->contains($logAction)) {
    //         $this->logActions->add($logAction);
    //         $logAction->setUser($this);
    //     }

    //     return $this;
    // }

    // public function removeLogAction(LogAction $logAction): static
    // {
    //     if ($this->logActions->removeElement($logAction)) {
    //         // set the owning side to null (unless already changed)
    //         if ($logAction->getUser() === $this) {
    //             $logAction->setUser(null);
    //         }
    //     }

    //     return $this;
    // }

    /**
     * @return Collection<int, ProjetDcao>
     */
    public function getProjetDcaos(): Collection
    {
        return $this->projetDcaos;
    }

    public function addProjetDcao(ProjetDcao $projetDcao): static
    {
        if (!$this->projetDcaos->contains($projetDcao)) {
            $this->projetDcaos->add($projetDcao);
            $projetDcao->setClient($this);
        }

        return $this;
    }

    public function removeProjetDcao(ProjetDcao $projetDcao): static
    {
        if ($this->projetDcaos->removeElement($projetDcao)) {
            // set the owning side to null (unless already changed)
            if ($projetDcao->getClient() === $this) {
                $projetDcao->setClient(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ProjetDcao>
     */
    public function getGroupementDcao(): Collection
    {
        return $this->GroupementDcao;
    }

    public function addGroupementDcao(ProjetDcao $groupementDcao): static
    {
        if (!$this->GroupementDcao->contains($groupementDcao)) {
            $this->GroupementDcao->add($groupementDcao);
            $groupementDcao->setGroupement($this);
        }

        return $this;
    }

    public function removeGroupementDcao(ProjetDcao $groupementDcao): static
    {
        if ($this->GroupementDcao->removeElement($groupementDcao)) {
            // set the owning side to null (unless already changed)
            if ($groupementDcao->getGroupement() === $this) {
                $groupementDcao->setGroupement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ProjetDcao>
     */
    public function getMandataireGroupementDcao(): Collection
    {
        return $this->MandataireGroupementDcao;
    }

    public function addMandataireGroupementDcao(ProjetDcao $mandataireGroupementDcao): static
    {
        if (!$this->MandataireGroupementDcao->contains($mandataireGroupementDcao)) {
            $this->MandataireGroupementDcao->add($mandataireGroupementDcao);
            $mandataireGroupementDcao->setMandataireGroupement($this);
        }

        return $this;
    }

    public function removeMandataireGroupementDcao(ProjetDcao $mandataireGroupementDcao): static
    {
        if ($this->MandataireGroupementDcao->removeElement($mandataireGroupementDcao)) {
            // set the owning side to null (unless already changed)
            if ($mandataireGroupementDcao->getMandataireGroupement() === $this) {
                $mandataireGroupementDcao->setMandataireGroupement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ProjetDcao>
     */
    public function getAdjudicataireDcao(): Collection
    {
        return $this->AdjudicataireDcao;
    }

    public function addAdjudicataireDcao(ProjetDcao $adjudicataireDcao): static
    {
        if (!$this->AdjudicataireDcao->contains($adjudicataireDcao)) {
            $this->AdjudicataireDcao->add($adjudicataireDcao);
            $adjudicataireDcao->setIdAdjudicataire($this);
        }

        return $this;
    }

    public function removeAdjudicataireDcao(ProjetDcao $adjudicataireDcao): static
    {
        if ($this->AdjudicataireDcao->removeElement($adjudicataireDcao)) {
            // set the owning side to null (unless already changed)
            if ($adjudicataireDcao->getIdAdjudicataire() === $this) {
                $adjudicataireDcao->setIdAdjudicataire(null);
            }
        }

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
            $depouillementMarch->setSoumissionnaire($this);
        }

        return $this;
    }

    public function removeDepouillementMarch(DepouillementMarche $depouillementMarch): static
    {
        if ($this->depouillementMarches->removeElement($depouillementMarch)) {
            // set the owning side to null (unless already changed)
            if ($depouillementMarch->getSoumissionnaire() === $this) {
                $depouillementMarch->setSoumissionnaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ListeTache>
     */
    public function getListeTaches(): Collection
    {
        return $this->listeTaches;
    }

    public function addListeTach(ListeTache $listeTach): static
    {
        if (!$this->listeTaches->contains($listeTach)) {
            $this->listeTaches->add($listeTach);
            $listeTach->setResponsable($this);
        }

        return $this;
    }

    public function removeListeTach(ListeTache $listeTach): static
    {
        if ($this->listeTaches->removeElement($listeTach)) {
            // set the owning side to null (unless already changed)
            if ($listeTach->getResponsable() === $this) {
                $listeTach->setResponsable(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Permission>
     */
    public function getPermissions(): Collection
    {
        return $this->permissions;
    }

    public function addPermission(Permission $permission): static
    {
        if (!$this->permissions->contains($permission)) {
            $this->permissions->add($permission);
            $permission->setDemandeur($this);
        }

        return $this;
    }

    public function removePermission(Permission $permission): static
    {
        if ($this->permissions->removeElement($permission)) {
            // set the owning side to null (unless already changed)
            if ($permission->getDemandeur() === $this) {
                $permission->setDemandeur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EvalMensuel>
     */
    public function getEvalMensuels(): Collection
    {
        return $this->evalMensuels;
    }

    public function addEvalMensuel(EvalMensuel $evalMensuel): static
    {
        if (!$this->evalMensuels->contains($evalMensuel)) {
            $this->evalMensuels->add($evalMensuel);
            $evalMensuel->setPersonnel($this);
        }

        return $this;
    }

    public function removeEvalMensuel(EvalMensuel $evalMensuel): static
    {
        if ($this->evalMensuels->removeElement($evalMensuel)) {
            // set the owning side to null (unless already changed)
            if ($evalMensuel->getPersonnel() === $this) {
                $evalMensuel->setPersonnel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Presence>
     */
    public function getPresences(): Collection
    {
        return $this->presences;
    }

    public function addPresence(Presence $presence): static
    {
        if (!$this->presences->contains($presence)) {
            $this->presences->add($presence);
            $presence->setPersonnel($this);
        }

        return $this;
    }

    public function removePresence(Presence $presence): static
    {
        if ($this->presences->removeElement($presence)) {
            // set the owning side to null (unless already changed)
            if ($presence->getPersonnel() === $this) {
                $presence->setPersonnel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Abscence>
     */
    public function getAbscences(): Collection
    {
        return $this->abscences;
    }

    public function addAbscence(Abscence $abscence): static
    {
        if (!$this->abscences->contains($abscence)) {
            $this->abscences->add($abscence);
            $abscence->setPersonnel($this);
        }

        return $this;
    }

    public function removeAbscence(Abscence $abscence): static
    {
        if ($this->abscences->removeElement($abscence)) {
            // set the owning side to null (unless already changed)
            if ($abscence->getPersonnel() === $this) {
                $abscence->setPersonnel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ProgrammationConge>
     */
    public function getProgrammationConges(): Collection
    {
        return $this->programmationConges;
    }

    public function addProgrammationConge(ProgrammationConge $programmationConge): static
    {
        if (!$this->programmationConges->contains($programmationConge)) {
            $this->programmationConges->add($programmationConge);
            $programmationConge->setPersonnel($this);
        }

        return $this;
    }

    public function removeProgrammationConge(ProgrammationConge $programmationConge): static
    {
        if ($this->programmationConges->removeElement($programmationConge)) {
            // set the owning side to null (unless already changed)
            if ($programmationConge->getPersonnel() === $this) {
                $programmationConge->setPersonnel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Reclamation>
     */
    public function getReclamations(): Collection
    {
        return $this->reclamations;
    }

    public function addReclamation(Reclamation $reclamation): static
    {
        if (!$this->reclamations->contains($reclamation)) {
            $this->reclamations->add($reclamation);
            $reclamation->setPersonnel($this);
        }

        return $this;
    }

    public function removeReclamation(Reclamation $reclamation): static
    {
        if ($this->reclamations->removeElement($reclamation)) {
            // set the owning side to null (unless already changed)
            if ($reclamation->getPersonnel() === $this) {
                $reclamation->setPersonnel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Sanction>
     */
    public function getSanctionsDestinataire(): Collection
    {
        return $this->sanctionsDestinataire;
    }

    public function addSanctionsDestinataire(Sanction $sanctionsDestinataire): static
    {
        if (!$this->sanctionsDestinataire->contains($sanctionsDestinataire)) {
            $this->sanctionsDestinataire->add($sanctionsDestinataire);
            $sanctionsDestinataire->setDestinataire($this);
        }

        return $this;
    }

    public function removeSanctionsDestinataire(Sanction $sanctionsDestinataire): static
    {
        if ($this->sanctionsDestinataire->removeElement($sanctionsDestinataire)) {
            // set the owning side to null (unless already changed)
            if ($sanctionsDestinataire->getDestinataire() === $this) {
                $sanctionsDestinataire->setDestinataire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Sanction>
     */
    public function getSanctionsOrigine(): Collection
    {
        return $this->sanctionsOrigine;
    }

    public function addSanctionsOrigine(Sanction $sanctionsOrigine): static
    {
        if (!$this->sanctionsOrigine->contains($sanctionsOrigine)) {
            $this->sanctionsOrigine->add($sanctionsOrigine);
            $sanctionsOrigine->setOrigine($this);
        }

        return $this;
    }

    public function removeSanctionsOrigine(Sanction $sanctionsOrigine): static
    {
        if ($this->sanctionsOrigine->removeElement($sanctionsOrigine)) {
            // set the owning side to null (unless already changed)
            if ($sanctionsOrigine->getOrigine() === $this) {
                $sanctionsOrigine->setOrigine(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Courrier>
     */
    public function getCourriers(): Collection
    {
        return $this->courriers;
    }

    public function addCourrier(Courrier $courrier): static
    {
        if (!$this->courriers->contains($courrier)) {
            $this->courriers->add($courrier);
            $courrier->setResponsableTraitement($this);
        }

        return $this;
    }

    public function removeCourrier(Courrier $courrier): static
    {
        if ($this->courriers->removeElement($courrier)) {
            // set the owning side to null (unless already changed)
            if ($courrier->getResponsableTraitement() === $this) {
                $courrier->setResponsableTraitement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVouses(): Collection
    {
        return $this->rendezVouses;
    }

    public function addRendezVouse(RendezVous $rendezVouse): static
    {
        if (!$this->rendezVouses->contains($rendezVouse)) {
            $this->rendezVouses->add($rendezVouse);
            $rendezVouse->setPersonnel($this);
        }

        return $this;
    }

    public function removeRendezVouse(RendezVous $rendezVouse): static
    {
        if ($this->rendezVouses->removeElement($rendezVouse)) {
            // set the owning side to null (unless already changed)
            if ($rendezVouse->getPersonnel() === $this) {
                $rendezVouse->setPersonnel(null);
            }
        }

        return $this;
    }

}