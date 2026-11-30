<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();

$titre = "Mes listes";
$listes = listerListes($pdo, $utilisateurId);

// Pourcentage de tâches terminées pour chaque liste (0 si la liste n'a aucune tâche)
foreach ($listes as $indice => $liste) {
    $listes[$indice]["pourcentage"] = $liste["nb_taches"] > 0
        ? (int) round($liste["nb_terminees"] * 100 / $liste["nb_taches"])
        : 0;
}

$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1>Mes listes</h1>

<?php if (count($listes) === 0): ?>
        <p>Vous n'avez encore aucune liste.</p>
<?php else: ?>
        <ul>
<?php foreach ($listes as $liste): ?>
            <li>
                <a href="liste.php?id=<?= (int) $liste["id"] ?>"><?= e($liste["nom"]) ?></a>
                : <?= (int) $liste["nb_taches"] ?> tâche(s), <?= $liste["pourcentage"] ?> % terminées
            </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
<?php require __DIR__ . "/includes/pied.php"; ?>
