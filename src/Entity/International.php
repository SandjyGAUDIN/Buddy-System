<?php

namespace App\Entity;

use App\Repository\InternationalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InternationalRepository::class)]
class International extends Etudiant
{
    /**
     * @var Collection<int, Sejour>
     */
    #[ORM\OneToMany(targetEntity: Sejour::class, mappedBy: 'EtudInternational')]
    private Collection $sejours;

    #[ORM\ManyToOne(inversedBy: 'etudInternationals')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Pays $pays = null;

    #[ORM\ManyToOne(inversedBy: 'etudInternationals')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Famille $famille = null;

    public function __construct()
    {
        parent::__construct();
        $this->sejours = new ArrayCollection();
    }

    /*
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    */

    /**
     * @return Collection<int, Sejour>
     */
    public function getSejours(): Collection
    {
        return $this->sejours;
    }

    public function addSejour(Sejour $sejour): static
    {
        if (!$this->sejours->contains($sejour)) {
            $this->sejours->add($sejour);
            $sejour->setEtudInternational($this);
        }

        return $this;
    }

    public function removeSejour(Sejour $sejour): static
    {
        if ($this->sejours->removeElement($sejour)) {
            // set the owning side to null (unless already changed)
            if ($sejour->getEtudInternational() === $this) {
                $sejour->setEtudInternational(null);
            }
        }

        return $this;
    }

    public function getPays(): ?Pays
    {
        return $this->pays;
    }

    public function setPays(?Pays $pays): static
    {
        $this->pays = $pays;

        return $this;
    }

    public function getFamille(): ?Famille
    {
        return $this->famille;
    }

    public function setFamille(?Famille $famille): static
    {
        $this->famille = $famille;

        return $this;
    }
}
