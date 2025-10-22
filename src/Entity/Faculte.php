<?php

namespace App\Entity;

use App\Repository\FaculteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FaculteRepository::class)]
class Faculte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $cnss = null;

    /**
     * @var Collection<int, departement>
     */
    #[ORM\OneToMany(targetEntity: departement::class, mappedBy: 'faculte')]
    private Collection $departement;

    /**
     * @var Collection<int, Departement>
     */
    #[ORM\OneToMany(targetEntity: Departement::class, mappedBy: 'facul')]
    private Collection $departements;

    public function __construct()
    {
        $this->departement = new ArrayCollection();
        $this->departements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getCnss(): ?int
    {
        return $this->cnss;
    }

    public function setCnss(int $cnss): static
    {
        $this->cnss = $cnss;

        return $this;
    }

    /**
     * @return Collection<int, departement>
     */
    public function getDepartement(): Collection
    {
        return $this->departement;
    }

    public function addDepartement(departement $departement): static
    {
        if (!$this->departement->contains($departement)) {
            $this->departement->add($departement);
            $departement->setFaculte($this);
        }

        return $this;
    }

    public function removeDepartement(departement $departement): static
    {
        if ($this->departement->removeElement($departement)) {
            // set the owning side to null (unless already changed)
            if ($departement->getFaculte() === $this) {
                $departement->setFaculte(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Departement>
     */
    public function getDepartements(): Collection
    {
        return $this->departements;
    }
}
