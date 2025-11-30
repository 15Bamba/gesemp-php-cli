<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Employe;
use App\Repository\EmployeRepository;

class EmployeRepositoryMemory implements EmployeRepository
{
    /**
     * @var Employe[]
     */
    private static array $employes = [];
    private static int $lastId = 0;

    public function save(Employe $employe): Employe
    {
        if ($employe->getId() === 0) {
            self::$lastId++;
            
            // Création d'une nouvelle instance avec l'ID auto-incrémenté.
            // Note: Le constructeur de Employe exige toutes les propriétés, y compris un ID.
            // Pour simuler l'auto-incrémentation, nous devrions idéalement utiliser 
            // un DTO ou une méthode factory, mais pour la simplicité de l'exercice:
            // Nous considérons ici que $employe en entrée est une DTO temporaire 
            // ou une instance partiellement remplie (en pratique, nous ne pouvons pas 
            // vraiment modifier l'ID car il est `private` sans setter).
            // Dans ce contexte d'exercice, nous partons du principe que $employe 
            // est une 'nouvelle' donnée.
            
            // Puisque l'Entité Employe est stricte dans son constructeur:
            // Pour l'exercice, nous allons déconstruire/reconstruire l'objet
            $newEmploye = new Employe(
                self::$lastId,
                $employe->getNom(),
                $employe->getTel(),
                $employe->getSalaire(),
                $employe->getSpecialite(),
                $employe->getDepartement()
            );

            self::$employes[self::$lastId] = $newEmploye;
            return $newEmploye;
        }

        // Cas de mise à jour (non utilisé pour l'instant)
        self::$employes[$employe->getId()] = $employe;
        return $employe;
    }

    /**
     * @param int $departementId
     * @return Employe[]
     */
    public function findByDepartement(int $departementId): array
    {
        $filteredEmployes = [];
        foreach (self::$employes as $employe) {
            if ($employe->getDepartement()->getId() === $departementId) {
                $filteredEmployes[] = $employe;
            }
        }
        return $filteredEmployes;
    }
}