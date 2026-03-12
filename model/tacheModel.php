<?php
require_once __DIR__ . '/../data/data.php';


//fonction qui me retourne les tahes d'un utilisateur specifique en fonction de son id
function getAllTachesForUser(int $id):array{
    $tab = [];
    $taches = $_SESSION['taches'];
    foreach($taches as $tache){
        if($tache['id_user'] == $id){
            $tab[] = $tache;
        }
    }
    return $tab;
}
//fonction qui me retourne n=un nouveau id
function newId() {
    $maxId = 0;
    foreach ($_SESSION['articles'] as $article) {
        if ($article['id'] > $maxId) {
            $maxId = $article['id'];
        }
    }
    return $maxId + 1;
}
//fonction qui me permet d'afficher l'etat de la tache
function etatTache($tache){
    if($tache['etat'] == 1){
        return "En cours";
    }else{
        return "Terminer";
    }
}
//fonction qui me permet de faire des etats un chiffre
function toEtatToNum($etat){
    if(strtolower($etat) == 'termine'){
        return 0;
    }else{
        return 1;
    }
}
//filtre de tache par etat
function filterTache($taches,$fil){
    $filtre = [];
    foreach($taches as $tache){
        if($tache['etat'] == toEtatToNum($fil)){
            $filtre[] = $tache;
        }
    }
    return $filtre;
}

