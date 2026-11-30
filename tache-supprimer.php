<?php
declare(strict_types=1);

// Page d'action : reçoit le formulaire de suppression (liste.php), n'affiche rien.
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();
exigerPost();

$tacheId = (int) ($_POST["id"] ?? 0);

// S6 : la tâche doit appartenir à l'utilisateur (via sa liste), sinon "introuvable"
$tache = trouverTache($pdo, $tacheId, $utilisateurId);
if ($tache === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

supprimerTache($pdo, $tacheId, $utilisateurId);

ajouterMessage("succes", "La tâche a été supprimée.");
header("Location: liste.php?id=" . (int) $tache["liste_id"]);
exit;
