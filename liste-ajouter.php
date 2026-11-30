<?php
declare(strict_types=1);

// Page d'action : reçoit le formulaire de listes.php, n'affiche rien.
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();   // S5 : réservée aux membres
exigerPost();                      // S7 : rien ne se passe si la page est ouverte par un lien

$nom = trim($_POST["nom"] ?? "");

// S8 : vérification côté serveur
$erreur = verifierNomListe($nom);
if ($erreur !== null) {
    ajouterMessage("erreur", $erreur);
    header("Location: listes.php");
    exit;
}

// S9 : le propriétaire vient de la session, pas du formulaire
$listeId = ajouterListe($pdo, $nom, $utilisateurId);

ajouterMessage("succes", "La liste a été créée.");
header("Location: liste.php?id=" . $listeId);   // S7 : redirection après la modification
exit;
