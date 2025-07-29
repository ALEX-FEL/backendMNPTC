<?php

namespace App\Entity\Com;

use App\Repository\Com\barbillardRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: barbillardRepository::class)]
#[ORM\Table(name: '`com_barbillard`')]
#[ORM\HasLifecycleCallbacks]
#[ORM\Index(name: 'IDX_SEARCH_BARBILLARD', columns: ['search'])]
class barbillard
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?int $id = null;

    #[ORM\Column(name: '`date`', type: 'datetime', nullable: true)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(name: '`reference`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?string $reference = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?string $objet = null;

    #[ORM\Column(name: '`type_document`', type: 'string', length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?string $typeDocument = null;

    #[ORM\Column(name: '`pj`', type: 'string', length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    #[Groups(['GetCollection:barbillard', 'Get:barbillard'])]
    private ?string $pj = null;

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

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(null|string|\DateTimeInterface $date): self
    {
        if ($date === null) {
            $this->date = null;
        } elseif (is_string($date)) {
            // Essayer plusieurs formats
            $formats = ['Y-m-d H:i:s', 'Y-m-d'];
            $convertedDate = false;

            foreach ($formats as $format) {
                $convertedDate = \DateTime::createFromFormat($format, $date);
                if ($convertedDate) {
                    break; // Conversion réussie
                }
            }

            if (!$convertedDate) {
                throw new \InvalidArgumentException("Format de date invalide pour date : $date. Formats acceptés : 'YYYY-MM-DD' ou 'YYYY-MM-DD HH:MM:SS'.");
            }

            $this->date = $convertedDate;
        } elseif ($date instanceof \DateTimeInterface) {
            $this->date = new \DateTime($date->format('Y-m-d H:i:s'));
        } else {
            throw new \InvalidArgumentException("Le type de date est invalide. Attendu : null, string ou \DateTimeInterface.");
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

    public function getTypeDocument(): ?string
    {
        return $this->typeDocument;
    }

    public function setTypeDocument(?string $typeDocument): static
    {
        $this->typeDocument = $typeDocument;

        $this->updateSearchField();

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
            ($this->typeDocument ?? '') . ' <br/> ' .
            ($this->date ? $this->date->format('Y-m-d') : '') . ' <br/> ' .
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
