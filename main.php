<?php

declare(strict_types=1);

// 1. Chargement de l'autoloader Composer (PSR-4)
require __DIR__ . '/vendor/autoload.php';

use App\Core\AppFactory;
use App\Entity\Specialite;

// On récupère les services nécessaires via la Factory
$departementService = AppFactory::getDepartementService();
$employeService = AppFactory::getEmployeService();

/**
 * Affiche le menu principal et demande une option à l'utilisateur.
 */
function displayMenu(): string
{
    echo "\n========================================\n";
    echo "         APPLICATION GESEMP (CLI)         \n";
    echo "========================================\n";
    echo "1. Ajouter un Département\n";
    echo "2. Lister tous les Départements\n";
    echo "3. Ajouter un Employé\n";
    echo "4. Lister les Employés d'un Département\n";
    echo "5. Quitter\n";
    echo "----------------------------------------\n";
    
    // readline est utilisé pour la saisie CLI interactive
    $choix = readline("Entrez votre choix (1-5): ");
    
    return trim($choix);
}

/**
 * Gère l'option 1: Ajouter un Département.
 */
function handleAddDepartement(): void
{
    global $departementService;

    echo "\n--- Ajout d'un Département ---\n";
    $nom = readline("Nom du Département: ");
    
    try {
        $departement = $departementService->createDepartement($nom);
        echo "\n✅ Département '{$departement->getNom()}' créé avec l'ID: {$departement->getId()}\n";
    } catch (Exception $e) {
        echo "❌ Erreur lors de la création du département: " . $e->getMessage() . "\n";
    }
}

/**
 * Gère l'option 2: Lister tous les Départements.
 */
function handleListDepartements(): void
{
    global $departementService;

    $departements = $departementService->getAllDepartements();

    echo "\n--- Liste des Départements ({count($departements)}) ---\n";

    if (empty($departements)) {
        echo "Aucun département enregistré.\n";
        return;
    }

    foreach ($departements as $dept) {
        $nbEmployes = count($dept->getEmployes());
        echo "ID: {$dept->getId()} | Nom: {$dept->getNom()} | Employés: {$nbEmployes}\n";
    }
}

/**
 * Gère l'option 3: Ajouter un Employé.
 */
function handleAddEmploye(): void
{
    global $departementService, $employeService;

    echo "\n--- Ajout d'un Employé ---\n";
    
    // 1. Saisie des informations de base
    $nom = readline("Nom de l'Employé: ");
    $tel = readline("Téléphone: ");
    $salaireStr = readline("Salaire (ex: 3500.50): ");
    $salaire = (float) $salaireStr;
    
    // 2. Choix de la Spécialité (Enum)
    $specialiteOptions = array_column(Specialite::cases(), 'value');
    echo "\nSpécialités disponibles: " . implode(', ', $specialiteOptions) . "\n";
    $specialiteChoix = readline("Entrez la spécialité (FullStack, Back-End, Front-End): ");
    
    try {
        $specialite = Specialite::from($specialiteChoix);
    } catch (ValueError $e) {
        echo "❌ Spécialité invalide. Annulation de la création de l'employé.\n";
        return;
    }

    // 3. Choix du Département (nécessite de lister les départements existants)
    $departements = $departementService->getAllDepartements();
    
    if (empty($departements)) {
        echo "❌ Aucun département disponible. Veuillez d'abord en créer un.\n";
        return;
    }
    
    echo "\nDépartements existants:\n";
    foreach ($departements as $dept) {
        echo " [{$dept->getId()}] {$dept->getNom()}\n";
    }
    
    $deptId = (int) readline("Entrez l'ID du département pour l'employé: ");
    
    try {
        $employe = $employeService->createEmploye($nom, $tel, $salaire, $specialite, $deptId);
        echo "\n✅ Employé '{$employe->getNom()}' créé et affecté à '{$employe->getDepartement()->getNom()}' (ID: {$employe->getId()})\n";
    } catch (Exception $e) {
        echo "❌ Erreur lors de la création: " . $e->getMessage() . "\n";
    }
}

/**
 * Gère l'option 4: Lister les Employés d'un Département.
 */
function handleListEmployesByDepartement(): void
{
    global $departementService, $employeService;
    
    $departements = $departementService->getAllDepartements();
    
    if (empty($departements)) {
        echo "❌ Aucun département enregistré pour lister les employés.\n";
        return;
    }

    echo "\nDépartements disponibles:\n";
    foreach ($departements as $dept) {
        echo " [{$dept->getId()}] {$dept->getNom()}\n";
    }

    $deptId = (int) readline("Entrez l'ID du département pour lister les employés: ");
    
    $departement = $departementService->getDepartementById($deptId);

    if (!$departement) {
        echo "❌ Département avec l'ID {$deptId} non trouvé.\n";
        return;
    }

    // On utilise la liste de l'Entité (relation bidirectionnelle) pour la cohérence
    $employes = $departement->getEmployes();
    
    echo "\n--- Employés du Département: {$departement->getNom()} ({count($employes)}) ---\n";
    
    if (empty($employes)) {
        echo "Ce département n'a pas encore d'employés.\n";
        return;
    }
    
    foreach ($employes as $emp) {
        echo "ID: {$emp->getId()} | Nom: {$emp->getNom()} | Spécialité: {$emp->getSpecialite()->value} | Salaire: {$emp->getSalaire()} \n";
    }
}


// --- BOUCLE PRINCIPALE DE L'APPLICATION ---
$running = true;

while ($running) {
    $choix = displayMenu();

    switch ($choix) {
        case '1':
            handleAddDepartement();
            break;
        case '2':
            handleListDepartements();
            break;
        case '3':
            handleAddEmploye();
            break;
        case '4':
            handleListEmployesByDepartement();
            break;
        case '5':
            echo "\n👋 Fermeture de l'application. Au revoir.\n";
            $running = false;
            break;
        default:
            echo "❌ Choix invalide. Veuillez entrer un numéro entre 1 et 5.\n";
            break;
    }
}