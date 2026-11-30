<?php
declare(strict_types=1);

// Fonctions utilitaires du projet (échappement, session, messages).
// Les requêtes SQL ne sont pas ici : elles sont dans requetes.php.

/**
 * Échappe un texte avant de l'afficher (faille XSS, règle S2).
 */
function e(string $texte): string
{
    return htmlspecialchars($texte);
}

/**
 * Renvoie l'id de l'utilisateur connecté, ou null si personne n'est connecté.
 * Cette valeur vient de la session (règle S9), jamais d'un formulaire ou de l'adresse.
 */
function utilisateurConnecte(): ?int
{
    return $_SESSION["utilisateur_id"] ?? null;
}

/**
 * Renvoie l'identifiant (le nom) de l'utilisateur connecté, ou null.
 */
function identifiantConnecte(): ?string
{
    return $_SESSION["utilisateur_identifiant"] ?? null;
}

/**
 * Réserve une page aux utilisateurs connectés (règle S5) et renvoie l'id de l'utilisateur.
 * Un visiteur est renvoyé vers la connexion, avec un message, et le script s'arrête.
 */
function reserverPage(): int
{
    $utilisateurId = utilisateurConnecte();

    if ($utilisateurId === null) {
        ajouterMessage("erreur", "Vous devez être connecté pour accéder à cette page.");
        header("Location: connexion.php");
        exit;
    }

    return $utilisateurId;
}

/**
 * Range un message dans la session pour l'afficher sur la page suivante.
 * $type vaut "succes" ou "erreur" (sert à choisir la couleur dans le CSS).
 */
function ajouterMessage(string $type, string $texte): void
{
    $_SESSION["messages"][] = ["type" => $type, "texte" => $texte];
}

/**
 * Renvoie les messages rangés dans la session, puis les retire :
 * un message ne s'affiche qu'une seule fois.
 */
function recupererMessages(): array
{
    $messages = $_SESSION["messages"] ?? [];
    unset($_SESSION["messages"]);
    return $messages;
}

/**
 * Valeurs autorisées du statut d'une tâche et leur libellé.
 * C'est le seul endroit où elles sont écrites : elles doivent correspondre à l'ENUM de la base.
 */
function statuts(): array
{
    return [
        "a_faire" => "À faire",
        "en_cours" => "En cours",
        "terminee" => "Terminée",
    ];
}

/**
 * Valeurs autorisées de la priorité d'une tâche et leur libellé.
 */
function priorites(): array
{
    return [
        "basse" => "Basse",
        "normale" => "Normale",
        "haute" => "Haute",
    ];
}

/**
 * Renvoie le libellé d'un statut (ou la valeur telle quelle si elle est inconnue).
 */
function libelleStatut(string $statut): string
{
    return statuts()[$statut] ?? $statut;
}

/**
 * Renvoie le libellé d'une priorité (ou la valeur telle quelle si elle est inconnue).
 */
function libellePriorite(string $priorite): string
{
    return priorites()[$priorite] ?? $priorite;
}
