<?php

namespace App\Entity;

use App\Repository\PaysRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaysRepository::class)]
class Pays
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nomPays = null;

    /**
     * @var Collection<int, International>
     */
    #[ORM\OneToMany(targetEntity: International::class, mappedBy: 'pays')]
    private Collection $etudInternationals;

    public function __construct()
    {
        $this->etudInternationals = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomPays(): ?string
    {
        return $this->nomPays;
    }

    public function setNomPays(string $nomPays): static
    {
        $this->nomPays = $nomPays;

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
            $etudInternational->setPays($this);
        }

        return $this;
    }

    public function removeEtudInternational(International $etudInternational): static
    {
        if ($this->etudInternationals->removeElement($etudInternational)) {
            // set the owning side to null (unless already changed)
            if ($etudInternational->getPays() === $this) {
                $etudInternational->setPays(null);
            }
        }

        return $this;
    }
}
