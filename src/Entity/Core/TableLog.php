<?php

namespace App\Entity\Core;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\Core\TableLogRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: TableLogRepository::class)]
#[ORM\Table(name: '`table_log`')]
class TableLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id_log`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?int $id = null;

    #[ORM\Column(name: '`Action`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?string $action = null;

    #[ORM\Column(name: '`table_name`', type: 'string', length: 255, nullable: false)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?string $tableName = null;

    #[ORM\Column(name: '`record_id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?int $recordId = null;

    #[ORM\Column(name: '`old_data`', type: 'json', nullable: true)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?array $oldData = null;

    #[ORM\Column(name: '`new_data`', type: 'json', nullable: true)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?array $newData = null;

    #[ORM\ManyToOne(targetEntity: 'User', inversedBy: 'tableLogs')]
    #[ORM\JoinColumn(name: '`modified_by`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:TableLog', 'Get:TableLog'])]
    private ?User $modified_by = null;

    #[ORM\Column(name: '`modified_at`', nullable: true)]
    private ?\DateTimeImmutable $modifiedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(?string $action): static
    {
        $this->action = $action;

        return $this;
    }

    public function getTableName(): ?string
    {
        return $this->tableName;
    }

    public function setTableName(?string $tableName): static
    {
        $this->tableName = $tableName;

        return $this;
    }

    public function getRecordId(): ?int
    {
        return $this->recordId;
    }

    public function setRecordId(?int $recordId): static
    {
        $this->recordId = $recordId;

        return $this;
    }

    public function getOlddata(): ?array
    {
        return $this->oldData;
    }

    public function setOlddata(?array $oldData): static
    {
        $this->oldData = $oldData;

        return $this;
    }

    public function getNewData(): ?array
    {
        return $this->newData;
    }

    public function setNewData(?array $newData): static
    {
        $this->newData = $newData;

        return $this;
    }

    public function getModifiedBy(): ?User
    {
        return $this->modified_by;
    }

    public function setModifiedBy(?User $modified_by): static
    {
        $this->modified_by = $modified_by;

        return $this;
    }

    public function getModifiedAt(): ?\DateTimeImmutable
    {
        return $this->modifiedAt;
    }

    public function setModifiedAt(?\DateTimeImmutable $modifiedAt): static
    {
        $this->modifiedAt = $modifiedAt;

        return $this;
    }
}
