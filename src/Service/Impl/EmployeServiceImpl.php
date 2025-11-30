<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Entity\Employe;
use App\Entity\Specialite;
use App\Repository\EmployeRepository;
use App\Service\EmployeService;
use App\Service\DepartementService;
use Exception;

class EmployeServiceImpl implements EmployeService
{
    private EmployeRepository $employeRepository;
    private DepartementService $departementService;

    public function __construct(
        EmployeRepository $employeRepository,
        DepartementService $departementService
    ) {
        $this->employeRepository = $employeRepository;
        $this->departementService = $departementService;
    }

    public function createEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe {
        $departement = $this->departementService->getDepartementById($departementId);

        if (!$departement) {
            throw new Exception("Le département avec l'ID $departementId n'existe pas.");
        }

        // Création de l'Entité Employe (ID à 0 pour auto-incrémentation)
        $employe = new Employe(0, $nom, $tel, $salaire, $specialite, $departement);
        
        // 1. Sauvegarde dans le Repository de l'employé
        $savedEmploye = $this->employeRepository->save($employe);
        
        // 2. Mise à jour de la relation bidirectionnelle : Ajout de l'employé au Département (Règle de gestion)
        $departement->addEmploye($savedEmploye);
        
        return $savedEmploye;
    }

    /**
     * @param int $departementId
     * @return Employe[]
     */
    public function getEmployesByDepartement(int $departementId): array
    {
        return $this->employeRepository->findByDepartement($departementId);
    }
}