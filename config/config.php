<?php
function getConnexion(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $host     = DB_HOST;
            $port     = DB_PORT;
            $dbname   = DB_NAME;
            $user     = DB_USER;
            $password = DB_PASSWORD;

            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

            $pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    return $pdo;
}