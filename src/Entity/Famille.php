<?php

namespace App\Entity;

use App\Repository\FamilleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FamilleRepository::class)]
class Famille extends Utilisateur
{
    /*
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    */

    #[ORM\Column(length: 30)]
    private ?string $nomFamille = null;

    /**
     * @var Collection<int, International>
     */
    #[ORM\OneToMany(targetEntity: International::class, mappedBy: 'famille')]
    private Collection $etudInternationals;

    /**
     * @var Collection<int, Evenement>
     */
    #[ORM\OneToMany(targetEntity: Evenement::class, mappedBy: 'famille')]
    private Collection $evenements;

    public function __construct()
    {
        parent::__construct();
        $this->etudInternationals = new ArrayCollection();
        $this->evenements = new ArrayCollection();
    }

    public function getNomFamille(): ?string
    {
        return $this->nomFamille;
    }

    public function setNomFamille(string $nomFamille): static
    {
        $this->nomFamille = $nomFamille;

        return $this;
    }

    /**
     * @return Collection<int, International>
     */
    public function getEtudInternationals(): Collection
    {
        return $this->etudInternationals;
    }

    public function addEtudInternational(International $etudInternational): static
    {
        if (!$this->etudInternationals->contains($etudInternational)) {
            $this->etudInternationals->add($etudInternational);
            $etudInternational->setFamille($this);
        }

        return $this;
    }

    public function removeEtudInternational(International $etudInternational): static
    {
        if ($this->etudInternationals->removeElement($etudInternational)) {
            // set the owning side to null (unless already changed)
            if ($etudInternational->getFamille() === $this) {
                $etudInternational->setFamille(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Evenement>
     */
    public function getEvenements(): Collection
    {
        return $this->evenements;
    }

    public function addEvenement(Evenement $evenement): static
    {
        if (!$this->evenements->contains($evenement)) {
            $this->evenements->add($evenement);
            $evenement->setFamille($this);
        }

        return $this;
    }

    public function removeEvenement(Evenement $evenement): static
    {
        if ($this->evenements->removeElement($evenement)) {
            // set the owning side to null (unless already changed)
            if ($evenement->getFamille() === $this) {
                $evenement->setFamille(null);
            }
        }

        return $this;
    }
}
