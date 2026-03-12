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