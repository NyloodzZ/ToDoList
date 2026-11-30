<?php
declare(strict_types=1);

// Page d'action : reçoit le formulaire de suppression (liste.php), n'affiche rien.
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();
exigerPost();

$listeId = (int) ($_POST["id"] ?? 0);

// S6 : la liste doit appartenir à l'utilisateur, sinon "introuvable"
if (trouverListe($pdo, $listeId, $utilisateurId) === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

supprimerListe($pdo, $listeId, $utilisateurId);

ajouterMessage("succes", "La liste et ses tâches ont été supprimées.");
header("Location: listes.php");
exit;
