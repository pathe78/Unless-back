<?php

namespace App\Entity;

use App\Repository\InscriptionVenteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptionVenteRepository::class)]
class InscriptionVente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptionVentes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cheval $cheval_id = null;

    #[ORM\ManyToOne(inversedBy: 'inscriptionVentes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Vente $vente_id = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    /**
     * @var Collection<int, Enchere>
     */
    #[ORM\OneToMany(targetEntity: Enchere::class, mappedBy: 'inscription_vente_id')]
    private Collection $encheres;

    public function __construct()
    {
        $this->encheres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChevalId(): ?Cheval
    {
        return $this->cheval_id;
    }

    public function setChevalId(?Cheval $cheval_id): static
    {
        $this->cheval_id = $cheval_id;

        return $this;
    }

    public function getVenteId(): ?Vente
    {
        return $this->vente_id;
    }

    public function setVenteId(?Vente $vente_id): static
    {
        $this->vente_id = $vente_id;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    /**
     * @return Collection<int, Enchere>
     */
    public function getEncheres(): Collection
    {
        return $this->encheres;
    }

    public function addEnchere(Enchere $enchere): static
    {
        if (!$this->encheres->contains($enchere)) {
            $this->encheres->add($enchere);
            $enchere->setInscriptionVenteId($this);
        }

        return $this;
    }

    public function removeEnchere(Enchere $enchere): static
    {
        if ($this->encheres->removeElement($enchere)) {
            // set the owning side to null (unless already changed)
            if ($enchere->getInscriptionVenteId() === $this) {
                $enchere->setInscriptionVenteId(null);
            }
        }

        return $this;
    }
}
