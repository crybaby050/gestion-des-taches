<?php
require_once __DIR__ . '/../model/tacheModel.php';

// Récupérer toutes les tâches
$taches = getAllTachesForUser(1);

// Appliquer le filtre si présent dans l'URL
if(isset($_GET['etat']) && !empty($_GET['etat'])){
    $etat = trim($_GET['etat']);
    $taches = filterTache($taches, $etat);
}

if(isset($_POST['enregistrer'])){
    $libelle = trim($_POST['libelle']);
    $desc = trim($_POST['description']);
    $date = trim($_POST['date']);
    addTache($libelle,$desc,$date);
}