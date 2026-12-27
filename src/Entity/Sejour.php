<?php

namespace App\Entity;

use App\Repository\SejourRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SejourRepository::class)]
class Sejour
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateArr = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateDep = null;

    #[ORM\ManyToOne(inversedBy: 'sejours')]
    #[ORM\JoinColumn(nullable: false)]
    private ?International $EtudInternational = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateArr(): ?\DateTime
    {
        return $this->dateArr;
    }

    public function setDateArr(\DateTime $dateArr): static
    {
        $this->dateArr = $dateArr;

        return $this;
    }

    public function getDateDep(): ?\DateTime
    {
        return $this->dateDep;
    }

    public function setDateDep(?\DateTime $dateDep): static
    {
        $this->dateDep = $dateDep;

        return $this;
    }

    public function getEtudInternational(): ?International
    {
        return $this->EtudInternational;
    }

    public function setEtudInternational(?International $EtudInternational): static
    {
        $this->EtudInternational = $EtudInternational;

        return $this;
    }
}
