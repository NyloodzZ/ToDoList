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
        <p><a href="tache-ajouter.php?liste=<?= (int) $liste["id"] ?>">Ajouter une tâche</a></p>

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
                    <th>Actions</th>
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
                    <td>
                        <form method="post" action="tache-statut.php">
                            <input type="hidden" name="id" value="<?= (int) $tache["id"] ?>">
                            <select name="statut">
<?php foreach (statuts() as $valeur => $libelle): ?>
                                <option value="<?= e($valeur) ?>"<?= $valeur === $tache["statut"] ? " selected" : "" ?>><?= e($libelle) ?></option>
<?php endforeach; ?>
                            </select>
                            <button type="submit">Changer</button>
                        </form>
                        <form method="post" action="tache-supprimer.php">
                            <input type="hidden" name="id" value="<?= (int) $tache["id"] ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
<?php endif; ?>

        <h2>Gérer la liste</h2>
        <form method="post" action="liste-renommer.php">
            <input type="hidden" name="id" value="<?= (int) $liste["id"] ?>">
            <label for="nom">Nom de la liste :</label>
            <input type="text" id="nom" name="nom" value="<?= e($liste["nom"]) ?>">
            <button type="submit">Renommer</button>
        </form>
        <form method="post" action="liste-supprimer.php">
            <input type="hidden" name="id" value="<?= (int) $liste["id"] ?>">
            <button type="submit">Supprimer la liste et ses tâches</button>
        </form>
<?php require __DIR__ . "/includes/pied.php"; ?>
