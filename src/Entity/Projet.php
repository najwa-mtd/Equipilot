<?php

namespace App\Entity;

use App\Repository\ProjetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $NomPr = null;

    #[ORM\Column(length: 150)]
    private ?string $StatutPr = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $DateDebut = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $DateFin = null;

    #[ORM\Column(length: 255)]
    private ?string $DescriptionPr = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Equipe $equipe = null;

    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'projet')]
    private Collection $taches;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomPr(): ?string
    {
        return $this->NomPr;
    }

    public function setNomPr(string $NomPr): static
    {
        $this->NomPr = $NomPr;

        return $this;
    }

    public function getStatutPr(): ?string
    {
        return $this->StatutPr;
    }

    public function setStatutPr(string $StatutPr): static
    {
        $this->StatutPr = $StatutPr;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->DateDebut;
    }

    public function setDateDebut(\DateTimeImmutable $DateDebut): static
    {
        $this->DateDebut = $DateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->DateFin;
    }

    public function setDateFin(\DateTimeImmutable $DateFin): static
    {
        $this->DateFin = $DateFin;

        return $this;
    }

    public function getDescriptionPr(): ?string
    {
        return $this->DescriptionPr;
    }

    public function setDescriptionPr(string $DescriptionPr): static
    {
        $this->DescriptionPr = $DescriptionPr;

        return $this;
    }

  
    public function getEquipe(): ?Equipe
    {
        return $this->equipe;
    }

    public function setEquipe(?Equipe $equipe): static
    {
        $this->equipe = $equipe;

        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTache(Tache $tache): static
    {
        if (!$this->taches->contains($tache)) {
            $this->taches->add($tache);
        }

        return $this;
    }

    public function removeTache(Tache $tache): static
    {
        $this->taches->removeElement($tache);

        return $this;
    }
}