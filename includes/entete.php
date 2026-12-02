<?php
declare(strict_types=1);

// Préparation du gabarit : qui est connecté ? (null si personne)
$identifiantConnecte = identifiantConnecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= e($titre) ?> - ToDoList</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Accueil</a>
<?php if ($identifiantConnecte !== null): ?>
            <a href="listes.php">Mes listes</a>
            <span>Connecté : <span class="pseudo"><?= e($identifiantConnecte) ?></span></span>
            <a href="deconnexion.php">Se déconnecter</a>
<?php else: ?>
            <a href="connexion.php">Connexion</a>
            <a href="inscription.php">Inscription</a>
<?php endif; ?>
        </nav>
    </header>
    <main>
<?php foreach ($messages as $message): ?>
        <p class="<?= e($message["type"]) ?>"><?= e($message["texte"]) ?></p>
<?php endforeach; ?>