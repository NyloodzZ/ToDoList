<?php
declare(strict_types=1);
// Pour eviter les conversions silencieuses (provoque des TypeError).

// Seul fichier du projet qui crée l'objet PDO.
// Il est inclus par le fichier de démarrage commun : $pdo est alors disponible dans toutes les pages.

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=todolist;charset=utf8mb4",
        "root",
        "",
        [
            // Une erreur SQL lance une exception au lieu d'échouer en silence
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Chaque ligne lue est un tableau associatif colonne => valeur
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Le détail technique va dans le journal des erreurs du serveur...
    error_log("Connexion à la base impossible : " . $e->getMessage());
    // ...et le visiteur ne voit qu'un message neutre.
    http_response_code(500);
    exit("Le service est momentanément indisponible. Réessayez plus tard.");
}
