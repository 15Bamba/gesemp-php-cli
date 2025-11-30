<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Employe;

interface EmployeRepository
{
    public function save(Employe $employe): Employe;
    
    /**
     * @param int $departementId
     * @return Employe[]
     */
    public function findByDepartement(int $departementId): array;
}