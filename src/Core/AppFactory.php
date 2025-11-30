<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\DepartementRepository;
use App\Repository\EmployeRepository;
use App\Repository\Memory\DepartementRepositoryMemory;
use App\Repository\Memory\EmployeRepositoryMemory;
use App\Service\DepartementService;
use App\Service\EmployeService;
use App\Service\Impl\DepartementServiceImpl;
use App\Service\Impl\EmployeServiceImpl;

class AppFactory
{
    private static ?DepartementRepository $departementRepository = null;
    private static ?EmployeRepository $employeRepository = null;
    private static ?DepartementService $departementService = null;
    private static ?EmployeService $employeService = null;

    /**
     * Fournit l'implémentation du Repository de Département (Memory).
     */
    public static function getDepartementRepository(): DepartementRepository
    {
        if (self::$departementRepository === null) {
            self::$departementRepository = new DepartementRepositoryMemory();
        }
        return self::$departementRepository;
    }

    /**
     * Fournit l'implémentation du Repository d'Employé (Memory).
     */
    public static function getEmployeRepository(): EmployeRepository
    {
        if (self::$employeRepository === null) {
            self::$employeRepository = new EmployeRepositoryMemory();
        }
        return self::$employeRepository;
    }

    /**
     * Fournit le Service de Département, en injectant son Repository.
     */
    public static function getDepartementService(): DepartementService
    {
        if (self::$departementService === null) {
            $repository = self::getDepartementRepository();
            self::$departementService = new DepartementServiceImpl($repository);
        }
        return self::$departementService;
    }

    /**
     * Fournit le Service d'Employé, en injectant ses dépendances (Repository et DepartementService).
     */
    public static function getEmployeService(): EmployeService
    {
        if (self::$employeService === null) {
            $employeRepository = self::getEmployeRepository();
            $departementService = self::getDepartementService(); // Le Service dépend d'un autre Service
            self::$employeService = new EmployeServiceImpl($employeRepository, $departementService);
        }
        return self::$employeService;
    }
}