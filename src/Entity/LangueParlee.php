<?php

namespace App\Entity;

use App\Repository\LangueParleeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LangueParleeRepository::class)]
class LangueParlee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 2)]
    private ?string $niveauLang = null;

    #[ORM\ManyToOne(targetEntity: Etudiant::class, inversedBy: 'languesParlees')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etudiant $etudiant = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Langue $langue = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNiveauLang(): ?string
    {
        return $this->niveauLang;
    }

    public function setNiveauLang(string $niveauLang): static
    {
        $this->niveauLang = $niveauLang;

        return $this;
    }

    public function getEtudiant(): ?Etudiant
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Etudiant $etudiant): static
    {
        $this->etudiant = $etudiant;

        return $this;
    }

    public function getLangue(): ?Langue
    {
        return $this->langue;
    }

    public function setLangue(?Langue $langue): static
    {
        $this->langue = $langue;

        return $this;
    }
}
