<?php

namespace App\Entity;

use App\Repository\SortieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SortieRepository::class)]
class Sortie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $descSortie = null;

    #[ORM\Column(length: 60)]
    private ?string $adrSortie = null;

    #[ORM\Column(length: 60)]
    private ?string $villeSortie = null;

    #[ORM\Column(length: 5)]
    private ?string $cpSortie = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateSortie = null;

    #[ORM\ManyToOne(inversedBy: 'sorties')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Etudiant $etudiant = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescSortie(): ?string
    {
        return $this->descSortie;
    }

    public function setDescSortie(string $descSortie): static
    {
        $this->descSortie = $descSortie;

        return $this;
    }

    public function getAdrSortie(): ?string
    {
        return $this->adrSortie;
    }

    public function setAdrSortie(string $adrSortie): static
    {
        $this->adrSortie = $adrSortie;

        return $this;
    }

    public function getVilleSortie(): ?string
    {
        return $this->villeSortie;
    }

    public function setVilleSortie(string $villeSortie): static
    {
        $this->villeSortie = $villeSortie;

        return $this;
    }

    public function getCpSortie(): ?string
    {
        return $this->cpSortie;
    }

    public function setCpSortie(string $cpSortie): static
    {
        $this->cpSortie = $cpSortie;

        return $this;
    }

    public function getDateSortie(): ?\DateTime
    {
        return $this->dateSortie;
    }

    public function setDateSortie(\DateTime $dateSortie): static
    {
        $this->dateSortie = $dateSortie;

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
}
