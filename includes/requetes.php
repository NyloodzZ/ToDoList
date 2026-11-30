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

/**
 * Crée une liste pour l'utilisateur et renvoie son identifiant.
 */
function ajouterListe(PDO $pdo, string $nom, int $utilisateurId): int
{
    $requete = $pdo->prepare(
        "INSERT INTO liste (nom, utilisateur_id) VALUES (:nom, :utilisateur_id)"
    );
    $requete->execute([
        "nom" => $nom,
        "utilisateur_id" => $utilisateurId,
    ]);
    return (int) $pdo->lastInsertId();
}

/**
 * Renomme une liste, seulement si elle appartient à l'utilisateur (règle S6).
 */
function renommerListe(PDO $pdo, int $listeId, string $nom, int $utilisateurId): void
{
    $requete = $pdo->prepare(
        "UPDATE liste SET nom = :nom WHERE id = :id AND utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "nom" => $nom,
        "id" => $listeId,
        "utilisateur_id" => $utilisateurId,
    ]);
}

/**
 * Supprime une liste, seulement si elle appartient à l'utilisateur (règle S6).
 * Ses tâches sont supprimées avec elle (ON DELETE CASCADE).
 */
function supprimerListe(PDO $pdo, int $listeId, int $utilisateurId): void
{
    $requete = $pdo->prepare(
        "DELETE FROM liste WHERE id = :id AND utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "id" => $listeId,
        "utilisateur_id" => $utilisateurId,
    ]);
}

/**
 * Ajoute une tâche à une liste. Le statut n'est pas fourni : la base met "a_faire" par défaut.
 * L'appelant doit avoir vérifié que la liste appartient à l'utilisateur (règle S6).
 */
function ajouterTache(PDO $pdo, int $listeId, string $titre, ?string $description, string $priorite, ?string $echeance): void
{
    $requete = $pdo->prepare(
        "INSERT INTO tache (liste_id, titre, description, priorite, echeance)
         VALUES (:liste_id, :titre, :description, :priorite, :echeance)"
    );
    $requete->execute([
        "liste_id" => $listeId,
        "titre" => $titre,
        "description" => $description,
        "priorite" => $priorite,
        "echeance" => $echeance,
    ]);
}

/**
 * Renvoie une tâche SI sa liste appartient à l'utilisateur (règle S6), sinon false.
 */
function trouverTache(PDO $pdo, int $tacheId, int $utilisateurId): array|false
{
    $requete = $pdo->prepare(
        "SELECT tache.*
         FROM tache
         INNER JOIN liste ON liste.id = tache.liste_id
         WHERE tache.id = :id AND liste.utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "id" => $tacheId,
        "utilisateur_id" => $utilisateurId,
    ]);
    return $requete->fetch();
}

/**
 * Change le statut d'une tâche, seulement si sa liste appartient à l'utilisateur (règle S6).
 */
function changerStatutTache(PDO $pdo, int $tacheId, string $statut, int $utilisateurId): void
{
    $requete = $pdo->prepare(
        "UPDATE tache
         INNER JOIN liste ON liste.id = tache.liste_id
         SET tache.statut = :statut
         WHERE tache.id = :id AND liste.utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "statut" => $statut,
        "id" => $tacheId,
        "utilisateur_id" => $utilisateurId,
    ]);
}

/**
 * Supprime une tâche, seulement si sa liste appartient à l'utilisateur (règle S6).
 */
function supprimerTache(PDO $pdo, int $tacheId, int $utilisateurId): void
{
    $requete = $pdo->prepare(
        "DELETE tache
         FROM tache
         INNER JOIN liste ON liste.id = tache.liste_id
         WHERE tache.id = :id AND liste.utilisateur_id = :utilisateur_id"
    );
    $requete->execute([
        "id" => $tacheId,
        "utilisateur_id" => $utilisateurId,
    ]);
}
