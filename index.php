<?php
declare(strict_types=1);

// Traitement : démarrage commun, puis préparation des variables de la page
require_once __DIR__ . "/includes/demarrage.php";

$titre = "Accueil";
$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1>Bienvenue sur ToDoList</h1>
        <p>Gérez vos listes de tâches.</p>
<?php require __DIR__ . "/includes/pied.php"; ?>
