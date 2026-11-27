<?php
declare(strict_types=1);

// Toutes les requêtes SQL du projet, dans des fonctions.
// Chaque fonction reçoit l'objet PDO en paramètre : une fonction ne voit pas les variables de la page.

/**
 * Cherche un utilisateur par son identifiant.
 * Renvoie la ligne (tableau associatif colonne => valeur), ou false s'il n'existe pas.
 */
function trouverUtilisateurParIdentifiant(PDO $pdo, string $identifiant): array|false
{
    $requete = $pdo->prepare("SELECT * FROM utilisateur WHERE identifiant = :identifiant");
    $requete->execute(["identifiant" => $identifiant]);
    return $requete->fetch();
}

/**
 * Ajoute un utilisateur et renvoie l'id créé par la base.
 * $mdpHash est l'empreinte du mot de passe (password_hash), jamais le mot de passe lui-même.
 */
function ajouterUtilisateur(PDO $pdo, string $identifiant, string $mdpHash): int
{
    $requete = $pdo->prepare(
        "INSERT INTO utilisateur (identifiant, mdp_hash) VALUES (:identifiant, :mdp_hash)"
    );
    $requete->execute([
        "identifiant" => $identifiant,
        "mdp_hash" => $mdpHash,
    ]);
    return (int) $pdo->lastInsertId();
}
