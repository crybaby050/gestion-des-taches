<?php

// Récupérer les tâches d’un utilisateur avec filtre optionnel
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

    // filtre état (optionnel)
    if (!empty($etat)) {
        $sql .= " AND etat = :etat";
        $params[':etat'] = toEtatToBool($etat);
    }

    $sql .= " ORDER BY date_echeance ASC";

    return executeSelect($sql, $params);
}

// Affichage état
function etatTache($tache)
{
    return $tache['etat'] ? "En cours" : "Terminé";
}

// Conversion texte → bool PostgreSQL
function toEtatToBool($etat): bool
{
    $etat = strtolower(trim($etat));

    if ($etat === "en cours") {
        return true;
    }

    if ($etat === "termine" || $etat === "terminé") {
        return false;
    }

    return true; // valeur par défaut
}

// Filtre inutile (gardé pour compatibilité)
function filterTache($taches, $fil)
{
    return $taches;
}

// Ajout tâche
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


// Supprimer une tâche
function deleteTache(int $id): void
{
    $sql = "DELETE FROM tache
            WHERE id = :id";

    executeUpdate($sql, [
        ':id' => $id
    ]);
}

function getTacheById(int $id): array|false
{
    $sql = "SELECT
                id,
                libelle,
                description,
                date_echeance AS date,
                etat,
                id_user
            FROM tache
            WHERE id = :id";

    return executeSelect($sql, [
        ':id' => $id
    ], true);
}

function updateTache(int $id, string $libelle, string $description, string $date): void
{
    $sql = "UPDATE tache
            SET
                libelle = :libelle,
                description = :description,
                date_echeance = :date
            WHERE id = :id";

    executeUpdate($sql, [
        ':libelle' => $libelle,
        ':description' => $description,
        ':date' => $date,
        ':id' => $id
    ]);
}

function terminerTache(int $id): void
{
    $sql = "UPDATE tache
            SET etat = FALSE
            WHERE id = :id";

    executeUpdate($sql, [
        ':id' => $id
    ]);
}