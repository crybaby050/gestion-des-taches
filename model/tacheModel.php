<?php

// Fonction qui retourne les tâches d'un utilisateur
// Si $etat est null, on retourne toutes les tâches
function getAllTachesForUser(int $id, ?string $etat = null): array
{
    $sql = "SELECT
                id,
                libelle,
                description,
                date_echeance AS date,
                etat,
                id_user
            FROM tache
            WHERE id_user = :id";

    $params = [
        ':id' => $id
    ];

    if ($etat !== null && $etat !== '') {
        $sql .= " AND etat = :etat";
        $params[':etat'] = toEtatToNum($etat);
    }

    $sql .= " ORDER BY date_echeance ASC";

    return executeSelect($sql, $params);
}

// Fonction qui permet d'afficher l'état de la tâche
function etatTache($tache)
{
    return $tache['etat'] ? "En cours" : "Terminer";
}

// Fonction qui convertit un état texte en booléen
function toEtatToNum($etat)
{
    return strtolower(trim($etat)) == "termine";
}

// Cette fonction est conservée pour ne pas casser le projet
// mais elle délègue simplement au filtrage SQL
function filterTache($taches, $fil)
{
    return $taches;
}

// Enregistrement d'une nouvelle tâche
function addTache($libelle, $desc, $date)
{
    $sql = "INSERT INTO tache(
                libelle,
                description,
                date_echeance,
                etat,
                id_user
            )
            VALUES(
                :libelle,
                :description,
                :date,
                TRUE,
                :id_user
            )";

    executeUpdate($sql, [
        ':libelle' => $libelle,
        ':description' => $desc,
        ':date' => $date,
        ':id_user' => 1
    ]);
}
