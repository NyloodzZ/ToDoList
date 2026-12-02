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

/**
 * Valeurs autorisées du tri des tâches et leur libellé.
 * "creation" est le tri par défaut (l'ordre dans lequel la base renvoie les tâches).
 */
function tris(): array
{
    return [
        "creation" => "Date de création",
        "titre" => "Titre",
        "echeance" => "Échéance",
    ];
}

/**
 * Lit une valeur texte dans un tableau reçu du navigateur ($_GET ou $_POST).
 * Renvoie "" si elle est absente ou si ce n'est pas un texte (par exemple nom[]=a, qui donne
 * un tableau et ferait échouer trim() avec strict_types). Les espaces autour sont retirés,
 * sauf si $nettoyer vaut false (cas du mot de passe).
 */
function lireTexte(array $source, string $cle, bool $nettoyer = true): string
{
    $valeur = $source[$cle] ?? "";
    if (!is_string($valeur)) {
        return "";
    }
    return $nettoyer ? trim($valeur) : $valeur;
}

/**
 * Lit une valeur texte dans l'adresse ($_GET).
 */
function lireGet(string $cle): string
{
    return lireTexte($_GET, $cle);
}

/**
 * Lit une valeur texte envoyée par un formulaire ($_POST).
 */
function lirePost(string $cle, bool $nettoyer = true): string
{
    return lireTexte($_POST, $cle, $nettoyer);
}

/**
 * Filtre puis trie des tâches déjà lues dans la base (règle S8 : les choix viennent de l'adresse).
 * Un statut ou une priorité inconnus sont ignorés (pas de filtre), un tri inconnu donne le tri par défaut.
 */
function filtrerTaches(array $taches, string $statut, string $priorite, string $mot, string $tri): array
{
    // Filtres : array_filter garde les tâches pour lesquelles la fonction renvoie true
    $taches = array_filter($taches, function (array $tache) use ($statut, $priorite, $mot): bool {
        if (isset(statuts()[$statut]) && $tache["statut"] !== $statut) {
            return false;
        }
        if (isset(priorites()[$priorite]) && $tache["priorite"] !== $priorite) {
            return false;
        }
        // Recherche dans le titre, sans tenir compte des majuscules (limite : les lettres accentuées)
        if ($mot !== "" && !str_contains(strtolower($tache["titre"]), strtolower($mot))) {
            return false;
        }
        return true;
    });

    // Tri : usort compare deux tâches à la fois. strcmp renvoie un nombre négatif, nul ou positif.
    // Depuis PHP 8, usort est stable : à égalité, les tâches gardent leur ordre d'origine.
    usort($taches, function (array $a, array $b) use ($tri): int {
        return match ($tri) {
            "titre" => strcasecmp($a["titre"], $b["titre"]),
            // Une tâche sans échéance (null) passe après les autres grâce à une date très lointaine
            "echeance" => strcmp($a["echeance"] ?? "9999-12-31", $b["echeance"] ?? "9999-12-31"),
            // "creation" et toute valeur inconnue : on ne change rien à l'ordre
            default => 0,
        };
    });

    return $taches;
}
