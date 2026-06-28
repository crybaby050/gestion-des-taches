<?php

require_once ROOT . '/model/tacheModel.php';
require_once ROOT . '/config/validator.php';

$liste = function () {

    $etat = $_GET['etat'] ?? null;

    if ($etat === "") {
        $etat = null;
    }

    $taches = getAllTachesForUser(1, $etat);

    loadView("liste", [
        "taches" => $taches
    ]);
};

$ajout = function () {

    $errors = [];
    $old = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {

        $old = $_POST;

        $errors = validDataTache($_POST);

        if (validate($errors)) {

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

$supprimer = function () {

    if (!isset($_REQUEST['id'])) {
        redirectTo("tache", "liste");
    }

    $id = (int) $_REQUEST['id'];

    deleteTache($id);

    redirectTo("tache", "liste");
};

$detail = function(){

    if(!isset($_REQUEST['id'])){
        redirectTo("tache","liste");
    }

    $tache = getTacheById((int)$_REQUEST['id']);

    loadView("detail",[
        "tache"=>$tache
    ]);
};

$modifier = function(){

    if(!isset($_REQUEST['id'])){
        redirectTo("tache","liste");
    }

    $id = (int)$_REQUEST['id'];

    $tache = getTacheById($id);

    if(!$tache){
        redirectTo("tache","liste");
    }

    $errors = [];

    if($_SERVER['REQUEST_METHOD']=="POST"){

        $errors = validDataTache($_POST);

        if(validate($errors)){

            updateTache(
                $id,
                trim($_POST['libelle']),
                trim($_POST['description']),
                trim($_POST['date'])
            );

            redirectTo("tache","liste");
        }
    }

    loadView("ajout",[
        "tache"=>$tache,
        "errors"=>$errors
    ]);
};

$terminer = function(){

    if(isset($_REQUEST['id'])){

        terminerTache((int)$_REQUEST['id']);
    }

    redirectTo("tache","liste");
};

$actions = [
    "liste"=>$liste,
    "ajout"=>$ajout,
    "modifier"=>$modifier,
    "detail"=>$detail,
    "supprimer"=>$supprimer,
    "terminer"=>$terminer
];

$action = $_REQUEST["action"] ?? "liste";

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    echo "Page introuvable";
    exit();
}
