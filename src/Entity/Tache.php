<?php

namespace App\Entity;

use App\Repository\TacheRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
class Tache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $Titre = null;

    #[ORM\Column(length: 255)]
    private ?string $DescriptionTa = null;

    #[ORM\Column(length: 20)]
    private ?string $Priorite = null;

    #[ORM\Column(length: 100)]
    private ?string $statutTa = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $DateLimite = null;
    
    #[ORM\ManyToOne(inversedBy: 'taches')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    #[ORM\ManyToOne(inversedBy: 'taches')]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->Titre;
    }

    public function setTitre(string $Titre): static
    {
        $this->Titre = $Titre;

        return $this;
    }

    public function getDescriptionTa(): ?string
    {
        return $this->DescriptionTa;
    }

    public function setDescriptionTa(string $DescriptionTa): static
    {
        $this->DescriptionTa = $DescriptionTa;

        return $this;
    }

    public function getPriorite(): ?string
    {
        return $this->Priorite;
    }

    public function setPriorite(string $Priorite): static
    {
        $this->Priorite = $Priorite;

        return $this;
    }

    public function getStatutTa(): ?string
    {
        return $this->statutTa;
    }

    public function setStatutTa(string $statutTa): static
    {
        $this->statutTa = $statutTa;

        return $this;
    }

    public function getDateLimite(): ?\DateTime
    {
        return $this->DateLimite;
    }

    public function setDateLimite(\DateTime $DateLimite): static
    {
        $this->DateLimite = $DateLimite;

        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }

    public function getUtilisateur(): ?User
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?User $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }
}
