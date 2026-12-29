<?php

// Connexion à la base (réglages XAMPP par défaut)
try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;dbname=location_voitures;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    exit("Service momentanément indisponible.");
}
