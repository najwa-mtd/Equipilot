<?php

namespace App\Entity;

use App\Repository\DepartementRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: DepartementRepository::class)]
class Departement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $NomDep = null;

    #[ORM\Column(length: 255)]
    private ?string $DescriptionDep = null;

    #[ORM\OneToMany(targetEntity: Equipe::class, mappedBy: 'departement')] 
    private Collection $equipes;

    public function __construct()
    {
        $this->equipes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomDep(): ?string
    {
        return $this->NomDep;
    }

    public function setNomDep(string $NomDep): static
    {
        $this->NomDep = $NomDep;

        return $this;
    }

    public function getDescriptionDep(): ?string
    {
        return $this->DescriptionDep;
    }

    public function setDescriptionDep(string $DescriptionDep): static
    {
        $this->DescriptionDep = $DescriptionDep;

        return $this;
    }

    /**
     * @return Collection<int, Equipe>
     */
    public function getEquipes(): Collection
    {
        return $this->equipes;
    }

    public function addEquipe(Equipe $equipe): static
    {
        if (!$this->equipes->contains($equipe)) {
            $this->equipes->add($equipe);
            $equipe->setDepartement($this);
        }

        return $this;
    }

    public function removeEquipe(Equipe $equipe): static
    {
        if ($this->equipes->removeElement($equipe)) {
            if ($equipe->getDepartement() === $this) {
                $equipe->setDepartement(null);
            }
        }

        return $this;
    }
}
