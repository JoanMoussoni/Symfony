<?php

namespace App\Entity;

use App\Repository\CoursRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoursRepository::class)]
class Cours
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Semestre = null;

    #[ORM\Column(length: 255)]
    private ?string $Nom = null;

    #[ORM\Column(length: 255)]
    private ?string $Description = null;

    #[ORM\Column(nullable: true)]
    private ?int $CM = null;

    #[ORM\Column(nullable: true)]
    private ?int $TD = null;

    #[ORM\Column(nullable: true)]
    private ?int $TP = null;

    #[ORM\Column(nullable: true)]
    private ?int $Etcs = null;

    #[ORM\ManyToOne(inversedBy: 'cours')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Formations $formation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSemestre(): ?string
    {
        return $this->Semestre;
    }

    public function setSemestre(string $Semestre): static
    {
        $this->Semestre = $Semestre;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->Nom;
    }

    public function setNom(string $Nom): static
    {
        $this->Nom = $Nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->Description;
    }

    public function setDescription(string $Description): static
    {
        $this->Description = $Description;

        return $this;
    }

    public function getCM(): ?int
    {
        return $this->CM;
    }

    public function setCM(?int $CM): static
    {
        $this->CM = $CM;

        return $this;
    }

    public function getTD(): ?int
    {
        return $this->TD;
    }

    public function setTD(?int $TD): static
    {
        $this->TD = $TD;

        return $this;
    }

    public function getTP(): ?int
    {
        return $this->TP;
    }

    public function setTP(?int $TP): static
    {
        $this->TP = $TP;

        return $this;
    }

    public function getEtcs(): ?int
    {
        return $this->Etcs;
    }

    public function setEtcs(?int $Etcs): static
    {
        $this->Etcs = $Etcs;

        return $this;
    }

    public function getFormation(): ?Formations
    {
        return $this->formation;
    }

    public function setFormation(?Formations $formation): static
    {
        $this->formation = $formation;

        return $this;
    }
}
