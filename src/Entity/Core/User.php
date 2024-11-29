<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\UserRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`core_users`')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['username'], errorPath: 'username', message: 'There is already a user with this username.')]
#[ORM\UniqueConstraint(name: 'IDX_UNIQ_IDENTIFIER_USERNAME_USER', fields: ['username'])]
#[ORM\Index(name: 'IDX_SEARCH_USER', columns: ['search'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User', 'GetCollection:Log'])]
    private ?int $id = null;

    #[ORM\Column(name: '`username`', type: 'string', length: 100, nullable: false, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User', 'GetCollection:Log'])]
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

    #[ORM\Column(name: '`email`', type: 'string', length: 100, nullable: true)]
    #[Assert\Email]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $email = null;

    #[ORM\Column(name: '`last_name`', type: 'string', length: 100, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $lastName =  null;

    #[ORM\Column(name: '`first_name`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $firstName =  null;

    #[ORM\Column(name: '`phone`', type: 'string', length: 50, nullable: true)]
    #[Assert\Regex('/[0-9]/')]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $phone =  null;

    #[ORM\Column(name: '`locale`', type: 'string', length: 2, nullable: true)]
    #[Assert\Length(max: 2)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $locale = null;

    #[ORM\Column(name: '`sexe`', type: 'string', length: 2, nullable: true)]
    #[Assert\Length(max: 2)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $sexe = null;

    #[ORM\Column(name: '`avatar`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $avatar = null;

    #[ORM\Column(name: '`about`', type: 'string', length: 255, nullable: true)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?string $about = null;

    #[ORM\Column(name: '`is_first_login`', type: 'boolean', options: ["default" => true], nullable: false)]
    private bool $isFirstLogin = true;

    #[ORM\Column(name: '`is_verified`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:User'])]
    private bool $isVerified = false;

    #[ORM\Column(name: '`is_delete`', type: 'boolean', options: ["default" => false], nullable: false)]
    #[Groups(['Get:User'])]
    private ?bool $isDelete = false;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`updated_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:User', 'Get:User'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    /**
     * @var Collection<int, UserRole>
     */
    #[ORM\OneToMany(targetEntity: UserRole::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $userRoles;

    public function __construct()
    {
        $this->userRoles = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getUsername();
    }

    public function getId(): ?int
    {
        return $this->id;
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
        $this->sexe = $sexe;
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
        if ($this->getCreatedAt() === null)
        {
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
        $this->search = $this->username . ' <br/> ' . ($this->email ?? '') . ' <br/> ' . $this->lastName . ' <br/> ' . ($this->firstName ?? '') . ' <br/> ' . ($this->phone ?? '') . ' <br/> ' . ($this->locale ?? '') . ' <br/> ' . ($this->sexe ?? '') . ' <br/> ' . ($this->about ?? ''). ' <br/> ' . ($this->avatar ?? '');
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
}