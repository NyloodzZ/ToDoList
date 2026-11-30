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

/**
 * Réserve une page d'action aux requêtes POST (règle S7).
 * Ouverte par un simple lien (GET), la page ne fait rien : elle renvoie vers Mes listes.
 */
function exigerPost(): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: listes.php");
        exit;
    }
}

/**
 * Vérifie le nom d'une liste (règle S8).
 * Renvoie le message d'erreur, ou null si le nom est valide.
 */
function verifierNomListe(string $nom): ?string
{
    if ($nom === "") {
        return "Le nom de la liste est obligatoire.";
    }
    // La colonne nom fait 100 caractères au maximum (strlen compte les octets : on reste en dessous)
    if (strlen($nom) > 100) {
        return "Le nom de la liste ne doit pas dépasser 100 caractères.";
    }
    return null;
}

/**
 * Vérifie les saisies d'une tâche (règle S8).
 * Renvoie la liste des messages d'erreur (vide si tout est valide).
 */
function verifierTache(string $titre, string $description, string $priorite, string $echeance): array
{
    $erreurs = [];

    if ($titre === "") {
        $erreurs[] = "Le titre est obligatoire.";
    } elseif (strlen($titre) > 150) {
        $erreurs[] = "Le titre ne doit pas dépasser 150 caractères.";
    }

    if (strlen($description) > 1000) {
        $erreurs[] = "La description ne doit pas dépasser 1000 caractères.";
    }

    // La priorité doit être une des valeurs autorisées (clés de priorites())
    if (!isset(priorites()[$priorite])) {
        $erreurs[] = "La priorité choisie n'est pas valide.";
    }

    // L'échéance est facultative ; si elle est remplie, ce doit être une vraie date AAAA-MM-JJ
    if ($echeance !== "") {
        $date = DateTime::createFromFormat("Y-m-d", $echeance);
        if ($date === false || $date->format("Y-m-d") !== $echeance) {
            $erreurs[] = "L'échéance n'est pas une date valide.";
        }
    }

    return $erreurs;
}
