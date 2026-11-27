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
 * Réserve une page aux utilisateurs connectés (règle S5).
 * Un visiteur est renvoyé vers la connexion, avec un message, et le script s'arrête.
 */
function reserverPage(): void
{
    if (utilisateurConnecte() === null) {
        ajouterMessage("erreur", "Vous devez être connecté pour accéder à cette page.");
        header("Location: connexion.php");
        exit;
    }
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
