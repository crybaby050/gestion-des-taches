<?php

require_once ROOT . '/model/tacheModel.php';
require_once ROOT . '/config/validator.php';

$liste = function(){

    $taches = getAllTachesForUser(1);

    if(isset($_GET['etat']) && !empty($_GET['etat'])){
        $etat = trim($_GET['etat']);
        $taches = filterTache($taches, $etat);
    }

    loadView("tache", [
        "taches" => $taches
    ]);
};

$ajout = function(){

    $errors = [];
    $old = [];

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])){

        $old = $_POST;

        $errors = validDataTache($_POST);

        if(validate($errors)){

            $libelle = trim($_POST['libelle']);
            $desc = trim($_POST['description']);
            $date = trim($_POST['date']);

            addTache($libelle, $desc, $date);

            redirectTo("tache", "liste");
        }
    }

    loadView("ajout", [
        "errors" => $errors,
        "tache" => null,
        "old" => $old
    ]);
};

$actions = [
    "liste" => $liste,
    "ajout" => $ajout
];

$action = $_REQUEST["action"] ?? "liste";

if(array_key_exists($action, $actions)){
    $actions[$action]();
}else{
    echo "Page introuvable";
    exit();
}