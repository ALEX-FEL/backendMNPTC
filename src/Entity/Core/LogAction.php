<?php

namespace App\Entity\Core;

use App\Repository\Core\LogActionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\MaxDepth;

#[ORM\Entity(repositoryClass: LogActionRepository::class)]
class LogAction
{
    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $method = null;

    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $url = null;

    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $requestData = null;

    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $createdAt = null;

    #[Groups(['GetCollection:LogAction'])]
    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $entitiesData = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'logActions')]
    #[ORM\JoinColumn(name: '`user`', referencedColumnName: '`id`', nullable: true)]
    #[Groups(['GetCollection:LogAction'])]
    /**
     * @MaxDepth(1)
     */
    #[MaxDepth(1)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMethod(): ?string
    {
        return $this->method;
    }

    public function setMethod(?string $method): static
    {
        $this->method = $method;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getRequestData(): ?array
    {
        return $this->requestData;
    }

    public function setRequestData(?array $requestData): static
    {
        $this->requestData = $requestData;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    #[ORM\PrePersist]
    public function initializeCreatedAt(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTime();
        }
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    // #[ORM\PrePersist] // Définit la date avant l'insertion
    // public function setCreatedAt(): void
    // {
    //     if ($this->createdAt === null) {
    //         $this->createdAt = new \DateTime();
    //     }
    // }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
    public function getEntitiesData(): ?array
    {
        return $this->entitiesData;
    }

    public function setEntitiesData(?array $entitiesData): static
    {
        $this->entitiesData = $entitiesData;
        return $this;
    }
}
