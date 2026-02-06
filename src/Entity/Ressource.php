<?php

namespace App\Entity;

use App\Repository\RessourceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
// On importe le validateur Symfony
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RessourceRepository::class)]
class Ressource
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre est obligatoire.")]
    #[Assert\Length(
        min: 5, 
        max: 100, 
        minMessage: "Le titre doit faire au moins {{ limit }} caractères.",
        maxMessage: "Le titre ne peut pas dépasser {{ limit }} caractères."
    )]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description ne peut pas être vide.")]
    #[Assert\Length(min: 10, minMessage: "La description est trop courte.")]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez choisir un type (Article, Vidéo...).")]
    private ?string $type = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le lien vers la ressource est obligatoire.")]
    #[Assert\Url(message: "Le lien '{{ value }}' n'est pas une URL valide.")]
    private ?string $lien = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url(message: "Le lien de l'image n'est pas valide.")]
    private ?string $image = null;

    #[ORM\Column]
    #[Assert\NotNull(message: "La date de publication est obligatoire.")]
    #[Assert\Type("\DateTimeImmutable")]
    private ?\DateTimeImmutable $datePublication = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero(message: "Le nombre de vues ne peut pas être négatif.")]
    private ?int $nbVues = null;

    #[ORM\ManyToOne(inversedBy: 'ressources')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "Veuillez associer une catégorie.")]
    private ?Categorie $categorie = null;

    // --- Garde tes getters et setters tels quels en dessous ---
    
    public function getId(): ?int { return $this->id; }

    public function getTitre(): ?string { return $this->titre; }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;
        return $this;
    }

    public function getDescription(): ?string { return $this->description; }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getType(): ?string { return $this->type; }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getLien(): ?string { return $this->lien; }

    public function setLien(string $lien): static
    {
        $this->lien = $lien;
        return $this;
    }

    public function getImage(): ?string { return $this->image; }

    public function setImage(?string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getDatePublication(): ?\DateTimeImmutable { return $this->datePublication; }

    public function setDatePublication(\DateTimeImmutable $datePublication): static
    {
        $this->datePublication = $datePublication;
        return $this;
    }

    public function getNbVues(): ?int { return $this->nbVues; }

    public function setNbVues(?int $nbVues): static
    {
        $this->nbVues = $nbVues;
        return $this;
    }

    public function getCategorie(): ?Categorie { return $this->categorie; }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }
}
