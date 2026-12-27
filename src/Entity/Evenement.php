<?php

namespace App\Entity;

use App\Repository\EvenementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EvenementRepository::class)]
class Evenement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $descEv = null;

    #[ORM\Column(length: 60)]
    private ?string $adrEv = null;

    #[ORM\Column(length: 60)]
    private ?string $villeEv = null;

    #[ORM\Column(length: 5)]
    private ?string $cpEv = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date est obligatoire.')]
    #[Assert\Type(\DateTimeInterface::class)]
    #[Assert\GreaterThan('today', message: "La date de l'événement doit être supérieure à aujourd'hui.")]
    private ?\DateTime $dateEv = null;

    #[ORM\ManyToOne(inversedBy: 'evenements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Famille $famille = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescEv(): ?string
    {
        return $this->descEv;
    }

    public function setDescEv(string $descEv): static
    {
        $this->descEv = $descEv;

        return $this;
    }

    public function getAdrEv(): ?string
    {
        return $this->adrEv;
    }

    public function setAdrEv(string $adrEv): static
    {
        $this->adrEv = $adrEv;

        return $this;
    }

    public function getVilleEv(): ?string
    {
        return $this->villeEv;
    }

    public function setVilleEv(string $villeEv): static
    {
        $this->villeEv = $villeEv;

        return $this;
    }

    public function getCpEv(): ?string
    {
        return $this->cpEv;
    }

    public function setCpEv(string $cpEv): static
    {
        $this->cpEv = $cpEv;

        return $this;
    }

    public function getDateEv(): ?\DateTime
    {
        return $this->dateEv;
    }

    public function setDateEv(\DateTime $dateEv): static
    {
        $this->dateEv = $dateEv;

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
