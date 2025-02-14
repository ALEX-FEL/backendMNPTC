<?php

namespace App\Entity\Acct;

use App\Repository\Acct\LiaisonEtapeCreanceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LiaisonEtapeCreanceRepository::class)]
class LiaisonEtapeCreance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: EtapeCreance::class, inversedBy: 'etape')]
    #[ORM\JoinColumn(name: "IDCREA", referencedColumnName: "id", nullable: true)]
    private ?EtapeCreance $creance = null;

    #[ORM\ManyToOne(targetEntity: EtapeCreance::class, inversedBy: 'liaisonEtapeCreances')]
    #[ORM\JoinColumn(name: "IDETAP", referencedColumnName: "id", nullable: true)]
    private ?EtapeCreance $etape = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreance(): ?Recouvrement
    {
        return $this->creance;
    }

    public function setCreance(?Recouvrement $creance): static
    {
        $this->creance = $creance;

        return $this;
    }

    public function getEtape(): ?EtapeCreance
    {
        return $this->etape;
    }

    public function setEtape(?EtapeCreance $etape): static
    {
        $this->etape = $etape;

        return $this;
    }
}
