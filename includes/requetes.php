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

/**
 * Renvoie les listes d'un utilisateur, avec le nombre de tâches et le nombre de tâches terminées.
 * Une liste sans tâche est renvoyée avec 0 et 0 (c'est le rôle du LEFT JOIN).
 */
function listerListes(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        "SELECT liste.id, liste.nom,
                COUNT(tache.id) AS nb_taches,
                COUNT(CASE WHEN tache.statut = 'terminee' THEN 1 END) AS nb_terminees
         FROM liste
         LEFT JOIN tache ON tache.liste_id = liste.id
         WHERE liste.utilisateur_id = :utilisateur_id
         GROUP BY liste.id, liste.nom
         ORDER BY liste.nom"
    );
    $requete->execute(["utilisateur_id" => $utilisateurId]);
    return $requete->fetchAll();
}

/**
 * Renvoie une liste SI elle appartient à l'utilisateur (règle S6), sinon false.
 * Une liste inexistante et la liste d'un autre donnent le même résultat : false.
 */
function trouverListe(PDO $pdo, int $listeId, int $utilisateurId): array|false
{
    $requete = $pdo->prepare(
        "SELECT * FROM liste WHERE id = :id AND utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "id" => $listeId,
        "utilisateur_id" => $utilisateurId,
    ]);
    return $requete->fetch();
}

/**
 * Renvoie les tâches d'une liste, seulement si la liste appartient à l'utilisateur (règle S6).
 */
function listerTaches(PDO $pdo, int $listeId, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        "SELECT tache.*
         FROM tache
         INNER JOIN liste ON liste.id = tache.liste_id
         WHERE tache.liste_id = :liste_id AND liste.utilisateur_id = :utilisateur_id
         ORDER BY tache.date_creation, tache.id"
    );
    $requete->execute([
        "liste_id" => $listeId,
        "utilisateur_id" => $utilisateurId,
    ]);
    return $requete->fetchAll();
}
