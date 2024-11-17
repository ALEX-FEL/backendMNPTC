<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\LogRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LogRepository::class)]
#[ORM\Table(name: '`core_logs`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_USER_ID_USER_LOG', columns: ['core_user_id'])]
#[ORM\Index(name: 'IDX_SEARCH_LOG', columns: ['search'])]
class Log
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:Log'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: 'User')]
    #[ORM\JoinColumn(name: '`core_user_id`', referencedColumnName: '`id`', nullable: true, onDelete: 'SET NULL')]
    #[Groups(['GetCollection:Log'])]
    private ?User $user = null;

    #[ORM\Column(name: '`level`', type: 'string', length: 50, nullable: false)]
    #[Assert\Length(max: 50)]
    #[Groups(['GetCollection:Log'])]
    private ?string $level = null;

    #[ORM\Column(name: '`message`', type: Types::TEXT, nullable: false)]
    #[Groups(['GetCollection:Log'])]
    private ?string $message = null;

    #[ORM\Column(name: '`context`', type: 'json', nullable: true)]
    #[Groups(['GetCollection:Log'])]
    private ?array $context = [];

    #[ORM\Column(name: '`channel`', type: 'string', length: 100, options: ['default' => 'default'], nullable: false)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:Log'])]
    private ?string $channel = null;

    #[ORM\Column(name: '`created_at`', type: Types::DATETIME_IMMUTABLE, options: ["default" => "CURRENT_TIMESTAMP"], nullable: false)]
    #[Groups(['GetCollection:Log'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: '`search`', type: 'string', length: 1000, nullable: true)]
    private ?string $search = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLevel(): ?string
    {
        return $this->level;
    }

    public function setLevel(?string $level): static
    {
        $this->level = $level;
        $this->updateSearchField();
        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): static
    {
        $this->message = $message;
        $this->updateSearchField();
        return $this;
    }

    public function getContext(): ?array
    {
        return $this->context;
    }

    public function setContext(?array $context): static
    {
        $this->context = $context;
        // $this->updateSearchField();
        return $this;
    }

    public function getChannel(): ?string
    {
        return $this->channel;
    }

    public function setChannel(?string $channel): static
    {
        $this->channel = $channel;
        $this->updateSearchField();
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    #[ORM\PrePersist]
    public function updateTimestamps()
    {
        $this->setCreatedAt(new \DateTimeImmutable);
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

    /**
     * Met à jour le champ `search` en combinant `name` et `description`.
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateSearchField(): void
    {
        // Convertir le tableau `context` en une chaîne JSON ou lisible
        $contextString = !empty($this->context) ? json_encode($this->context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';

        // Combiner les champs souhaités pour le champ `search`
        $this->search = implode(' <br/> ', array_filter([
            $this->level,
            $this->message,
            $contextString,
            $this->channel,
        ]));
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
