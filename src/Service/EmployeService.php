<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Employe;
use App\Entity\Specialite;

interface EmployeService
{
    public function createEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe;

    /**
     * @param int $departementId
     * @return Employe[]
     */
    public function getEmployesByDepartement(int $departementId): array;
}