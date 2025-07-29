<?php

namespace App\Entity\Projet;

use App\Repository\Projet\liaisonListeTacheRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: liaisonListeTacheRepository::class)]
#[ORM\Table(name: '`liaison_liste_tache`')]
#[ORM\HasLifecycleCallbacks]
class liaisonListeTache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: '`id`', type: 'integer', nullable: false)]
    #[Groups(['GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ListeTache::class, inversedBy: 'liaisonListeTaches')]
    #[ORM\JoinColumn(name: '`liste_tache`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]

    private ?ListeTache $listeTache = null;

    #[ORM\ManyToOne(targetEntity: ModeleTache::class, inversedBy: 'liaisonListeTaches')]
    #[ORM\JoinColumn(name: '`modele_tache`', referencedColumnName: '`id`', nullable: false)]
    #[Groups(['GetCollection:liaisonListeTache', 'Get:liaisonListeTache'])]
    private ?ModeleTache $modeleTache = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getListeTache(): ?ListeTache
    {
        return $this->listeTache;
    }

    public function setListeTache(?ListeTache $listeTache): static
    {
        $this->listeTache = $listeTache;

        return $this;
    }

    public function getModeleTache(): ?ModeleTache
    {
        return $this->modeleTache;
    }

    public function setModeleTache(?ModeleTache $modeleTache): static
    {
        $this->modeleTache = $modeleTache;

        return $this;
    }
}
