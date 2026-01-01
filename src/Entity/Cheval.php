<?php

namespace App\Entity;

use App\Repository\ChevalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChevalRepository::class)]
class Cheval
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $age = null;

    #[ORM\Column(length: 20)]
    private ?string $sexe = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 0)]
    private ?string $taille = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $pedigree = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\ManyToOne(inversedBy: 'chevaux')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur_id = null;

    /**
     * @var Collection<int, InscriptionVente>
     */
    #[ORM\OneToMany(targetEntity: InscriptionVente::class, mappedBy: 'cheval_id')]
    private Collection $inscriptionVentes;

    public function __construct()
    {
        $this->inscriptionVentes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getTaille(): ?string
    {
        return $this->taille;
    }

    public function setTaille(string $taille): static
    {
        $this->taille = $taille;

        return $this;
    }

    public function getPedigree(): ?string
    {
        return $this->pedigree;
    }

    public function setPedigree(string $pedigree): static
    {
        $this->pedigree = $pedigree;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getUtilisateurId(): ?Utilisateur
    {
        return $this->utilisateur_id;
    }

    public function setUtilisateurId(?Utilisateur $utilisateur_id): static
    {
        $this->utilisateur_id = $utilisateur_id;

        return $this;
    }

    /**
     * @return Collection<int, InscriptionVente>
     */
    public function getInscriptionVentes(): Collection
    {
        return $this->inscriptionVentes;
    }

    public function addInscriptionVente(InscriptionVente $inscriptionVente): static
    {
        if (!$this->inscriptionVentes->contains($inscriptionVente)) {
            $this->inscriptionVentes->add($inscriptionVente);
            $inscriptionVente->setChevalId($this);
        }

        return $this;
    }

    public function removeInscriptionVente(InscriptionVente $inscriptionVente): static
    {
        if ($this->inscriptionVentes->removeElement($inscriptionVente)) {
            // set the owning side to null (unless already changed)
            if ($inscriptionVente->getChevalId() === $this) {
                $inscriptionVente->setChevalId(null);
            }
        }

        return $this;
    }
}
