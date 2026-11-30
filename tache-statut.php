<?php
declare(strict_types=1);

// Page d'action : reçoit le formulaire de changement de statut (liste.php), n'affiche rien.
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();
exigerPost();

$tacheId = (int) ($_POST["id"] ?? 0);
$statut = $_POST["statut"] ?? "";

// S6 : la tâche doit appartenir à l'utilisateur (via sa liste), sinon "introuvable"
$tache = trouverTache($pdo, $tacheId, $utilisateurId);
if ($tache === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

// S8 : le statut doit faire partie des valeurs autorisées
if (!isset(statuts()[$statut])) {
    ajouterMessage("erreur", "Le statut choisi n'est pas valide.");
} else {
    changerStatutTache($pdo, $tacheId, $statut, $utilisateurId);
    ajouterMessage("succes", "Le statut de la tâche a été modifié.");
}

header("Location: liste.php?id=" . (int) $tache["liste_id"]);
exit;
