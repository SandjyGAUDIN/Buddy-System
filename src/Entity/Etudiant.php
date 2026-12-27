<?php

namespace App\Entity;

use App\Repository\EtudiantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtudiantRepository::class)]
abstract class Etudiant extends Utilisateur
{
    /*
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    */

    #[ORM\Column(length: 30)]
    private ?string $nomEtud = null;

    #[ORM\Column(length: 30)]
    private ?string $pnomEtud = null;

    #[ORM\Column(length: 1)]
    private ?string $sexe = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateNais = null;

    #[ORM\Column(length: 4)]
    private ?string $formation = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $descEtud = null;

    /**
     * @var Collection<int, Sortie>
     */
    #[ORM\OneToMany(targetEntity: Sortie::class, mappedBy: 'etudiant')]
    private Collection $sorties;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'etudSupervises')]
    #[ORM\JoinColumn(nullable: true)]
    private ?self $etudSuperviseur = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'etudSuperviseur')]
    private Collection $etudSupervises;

    /**
     * @var Collection<int, Hobby>
     */
    #[ORM\ManyToMany(targetEntity: Hobby::class, mappedBy: 'etudiants')]
    private Collection $hobbies;

    /**
     * @var Collection<int, LangueParlee>
     */
    #[ORM\OneToMany(targetEntity: LangueParlee::class, mappedBy: 'etudiant')]
    private Collection $languesParlees;

    public function __construct()
    {
        parent::__construct();
        $this->sorties = new ArrayCollection();
        $this->etudSupervises = new ArrayCollection();
        $this->hobbies = new ArrayCollection();
        $this->languesParlees = new ArrayCollection();
    }

    public function getNomEtud(): ?string
    {
        return $this->nomEtud;
    }

    public function setNomEtud(string $nomEtud): static
    {
        $this->nomEtud = $nomEtud;

        return $this;
    }

    public function getPnomEtud(): ?string
    {
        return $this->pnomEtud;
    }

    public function setPnomEtud(string $pnomEtud): static
    {
        $this->pnomEtud = $pnomEtud;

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

    public function getDateNais(): ?\DateTime
    {
        return $this->dateNais;
    }

    public function setDateNais(\DateTime $dateNais): static
    {
        $this->dateNais = $dateNais;

        return $this;
    }

    public function getFormation(): ?string
    {
        return $this->formation;
    }

    public function setFormation(string $formation): static
    {
        $this->formation = $formation;

        return $this;
    }

    public function getDescEtud(): ?string
    {
        return $this->descEtud;
    }

    public function setDescEtud(?string $descEtud): static
    {
        $this->descEtud = $descEtud;

        return $this;
    }

    /**
     * @return Collection<int, Sortie>
     */
    protected function getSorties(): Collection
    {
        return $this->sorties;
    }

    protected function addSortie(Sortie $sortie): static
    {
        if (!$this->sorties->contains($sortie)) {
            $this->sorties->add($sortie);
            $sortie->setEtudiant($this);
        }

        return $this;
    }

    protected function removeSortie(Sortie $sortie): static
    {
        if ($this->sorties->removeElement($sortie)) {
            // set the owning side to null (unless already changed)
            if ($sortie->getEtudiant() === $this) {
                $sortie->setEtudiant(null);
            }
        }

        return $this;
    }

    public function getEtudSuperviseur(): ?self
    {
        return $this->etudSuperviseur;
    }

    public function setEtudSuperviseur(?self $etudSuperviseur): static
    {
        $this->etudSuperviseur = $etudSuperviseur;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getEtudSupervises(): Collection
    {
        return $this->etudSupervises;
    }

    protected function addEtudSupervise(self $etudSupervise): static
    {
        if (!$this->etudSupervises->contains($etudSupervise)) {
            $this->etudSupervises->add($etudSupervise);
            $etudSupervise->setEtudSuperviseur($this);
        }

        return $this;
    }

    protected function removeEtudSupervise(self $etudSupervise): static
    {
        if ($this->etudSupervises->removeElement($etudSupervise)) {
            // set the owning side to null (unless already changed)
            if ($etudSupervise->getEtudSuperviseur() === $this) {
                $etudSupervise->setEtudSuperviseur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Hobby>
     */
    public function getHobbies(): Collection
    {
        return $this->hobbies;
    }

    public function addHobby(Hobby $hobby): static
    {
        if (!$this->hobbies->contains($hobby)) {
            $this->hobbies->add($hobby);
            $hobby->addEtudiant($this);
        }

        return $this;
    }

    public function removeHobby(Hobby $hobby): static
    {
        if ($this->hobbies->removeElement($hobby)) {
            $hobby->removeEtudiant($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, LangueParlee>
     */
    public function getLanguesParlees(): Collection
    {
        return $this->languesParlees;
    }

    protected function addLangueParlee(LangueParlee $langueParlee): static
    {
        if (!$this->languesParlees->contains($langueParlee)) {
            $this->languesParlees->add($langueParlee);
            $langueParlee->setEtudiant($this);
        }

        return $this;
    }

    protected function removeLangueParlee(LangueParlee $langueParlee): static
    {
        if ($this->languesParlees->removeElement($langueParlee)) {
            // set the owning side to null (unless already changed)
            if ($langueParlee->getEtudiant() === $this) {
                $langueParlee->setEtudiant(null);
            }
        }

        return $this;
    }
}
