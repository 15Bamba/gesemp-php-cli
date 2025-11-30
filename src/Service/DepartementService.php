<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Departement;

interface DepartementService
{
    public function createDepartement(string $nom): Departement;
    
    /**
     * @return Departement[]
     */
    public function getAllDepartements(): array;
    
    public function getDepartementById(int $id): ?Departement;
}