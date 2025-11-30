<?php

declare(strict_types=1);

namespace App\Entity;

class Departement
{
    public function __construct(
        private int $id,
        private string $nom,
        private array $employes = []
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    /**
     * @return Employe[]
     */
    public function getEmployes(): array
    {
        return $this->employes;
    }

    public function addEmploye(Employe $employe): void
    {
        $this->employes[] = $employe;
    }
}