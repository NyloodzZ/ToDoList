<?php
declare(strict_types=1);

// Page d'action : reçoit le formulaire de renommage (liste.php), n'affiche rien.
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();
exigerPost();

$listeId = (int) ($_POST["id"] ?? 0);
$nom = trim($_POST["nom"] ?? "");

// S6 : la liste doit appartenir à l'utilisateur, sinon "introuvable"
if (trouverListe($pdo, $listeId, $utilisateurId) === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

$erreur = verifierNomListe($nom);
if ($erreur !== null) {
    ajouterMessage("erreur", $erreur);
    header("Location: liste.php?id=" . $listeId);
    exit;
}

renommerListe($pdo, $listeId, $nom, $utilisateurId);

ajouterMessage("succes", "La liste a été renommée.");
header("Location: liste.php?id=" . $listeId);
exit;
