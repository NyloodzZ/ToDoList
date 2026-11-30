<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();

// L'identifiant vient de l'adresse : on le force en entier ("abc" ou l'absence de valeur donnent 0)
$listeId = (int) ($_GET["id"] ?? 0);

// La requête ne renvoie la liste que si elle appartient à l'utilisateur connecté (S6)
$liste = trouverListe($pdo, $listeId, $utilisateurId);

if ($liste === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

$taches = listerTaches($pdo, $listeId, $utilisateurId);

$titre = $liste["nom"];
$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1><?= e($liste["nom"]) ?></h1>
        <p><a href="listes.php">&larr; Mes listes</a></p>

<?php if (count($taches) === 0): ?>
        <p>Cette liste ne contient aucune tâche.</p>
<?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Échéance</th>
                </tr>
            </thead>
            <tbody>
<?php foreach ($taches as $tache): ?>
                <tr>
                    <td>
                        <?= e($tache["titre"]) ?>
<?php if ($tache["description"] !== null): ?>
                        <br><small><?= e($tache["description"]) ?></small>
<?php endif; ?>
                    </td>
                    <td><?= e(libelleStatut($tache["statut"])) ?></td>
                    <td><?= e(libellePriorite($tache["priorite"])) ?></td>
                    <td><?= $tache["echeance"] === null ? "Aucune" : e($tache["echeance"]) ?></td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
<?php endif; ?>
<?php require __DIR__ . "/includes/pied.php"; ?>
