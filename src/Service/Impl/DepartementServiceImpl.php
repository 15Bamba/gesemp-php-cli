<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Entity\Departement;
use App\Repository\DepartementRepository;
use App\Service\DepartementService;

class DepartementServiceImpl implements DepartementService
{
    private DepartementRepository $departementRepository;

    public function __construct(DepartementRepository $departementRepository)
    {
        $this->departementRepository = $departementRepository;
    }

    public function createDepartement(string $nom): Departement
    {
        // ID à 0 pour indiquer au Repository qu'il s'agit d'une nouvelle création (auto-incrémentée)
        $newDepartement = new Departement(0, $nom, []);
        
        return $this->departementRepository->save($newDepartement);
    }

    /**
     * @return Departement[]
     */
    public function getAllDepartements(): array
    {
        return $this->departementRepository->findAll();
    }
    
    public function getDepartementById(int $id): ?Departement
    {
        return $this->departementRepository->findById($id);
    }
}