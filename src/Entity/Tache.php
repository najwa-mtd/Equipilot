<?php

namespace App\Entity;

use App\Repository\TacheRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
class Tache
{
    public const STATUTS = ['À faire' => 'a_faire', 'En cours' => 'en_cours', 'Terminée' => 'terminee'];
    public const PRIORITES = ['Basse' => 'basse', 'Moyenne' => 'moyenne', 'Haute' => 'haute'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 150)]
    private ?string $titre = null;

    #[Assert\NotBlank]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 20)]
    private ?string $priorite = 'moyenne';

    #[Assert\NotBlank]
    #[ORM\Column(length: 20)]
    private ?string $statut = 'a_faire';

    #[Assert\NotNull]
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateLimite = null;

    #[Assert\NotNull]
    #[ORM\ManyToOne(inversedBy: 'taches')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    #[ORM\ManyToOne(inversedBy: 'taches')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?User $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPriorite(): ?string
    {
        return $this->priorite;
    }

    public function setPriorite(?string $priorite): static
    {
        $this->priorite = $priorite;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateLimite(): ?\DateTimeImmutable
    {
        return $this->dateLimite;
    }

    public function setDateLimite(?\DateTimeImmutable $dateLimite): static
    {
        $this->dateLimite = $dateLimite;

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

    public function getStatutLabel(): string
    {
        return array_search($this->statut, self::STATUTS) ?: '';
    }

    public function getPrioriteLabel(): string
    {
        return array_search($this->priorite, self::PRIORITES) ?: '';
    }

    public function isEnRetard(): bool
    {
        return $this->dateLimite !== null
            && $this->dateLimite < new \DateTimeImmutable('today')
            && $this->statut !== 'terminee';
    }

    #[Assert\Callback]
    public function validerResponsable(ExecutionContextInterface $context): void
    {
        if ($this->utilisateur && $this->projet
            && $this->utilisateur->getEquipe() !== $this->projet->getEquipe()) {
            $context->buildViolation('Ce membre n’est pas dans l’équipe du projet.')
                ->atPath('utilisateur')
                ->addViolation();
        }
    }
}