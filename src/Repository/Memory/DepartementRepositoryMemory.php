<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Departement;
use App\Repository\DepartementRepository;

class DepartementRepositoryMemory implements DepartementRepository
{
    /**
     * @var Departement[]
     */
    private static array $departements = [];
    private static int $lastId = 0;

    public function save(Departement $departement): Departement
    {
        if ($departement->getId() === 0) {
            self::$lastId++;
            
            // Utilisation d'une technique de Reflection pour contourner le constructeur 
            // et pouvoir définir l'ID après l'instanciation.
            // En PHP moderne, une approche plus simple est d'utiliser un DTO pour la création.
            // Pour rester simple et fidèle à la simulation 'compteur' Java, nous allons
            // simuler la création de l'objet avec l'ID auto-incrémenté.
            $newDepartement = new Departement(self::$lastId, $departement->getNom());
            self::$departements[self::$lastId] = $newDepartement;
            
            return $newDepartement;
        }

        // Cas de mise à jour (non utilisé pour l'instant)
        self::$departements[$departement->getId()] = $departement;
        return $departement;
    }

    /**
     * @return Departement[]
     */
    public function findAll(): array
    {
        return array_values(self::$departements);
    }

    public function findById(int $id): ?Departement
    {
        return self::$departements[$id] ?? null;
    }
}