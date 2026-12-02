<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$titre = "Accueil";

// Un visiteur voit la présentation ; un utilisateur connecté voit son tableau de bord
$utilisateurId = utilisateurConnecte();
if ($utilisateurId !== null) {
    $nbListes = compterListes($pdo, $utilisateurId);
    $tachesParStatut = compterTachesParStatut($pdo, $utilisateurId);
    $prochainesTaches = listerProchainesTaches($pdo, $utilisateurId);
}

$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
<?php if ($utilisateurId === null): ?>
        <h1>Bienvenue sur ToDoList</h1>
        <p>Gérez vos listes de tâches.</p>
<?php else: ?>
        <h1>Tableau de bord</h1>
        <p>Vous avez <?= $nbListes ?> liste(s). <a href="listes.php">Voir mes listes</a></p>

        <h2>Mes tâches par statut</h2>
        <ul>
<?php foreach (statuts() as $valeur => $libelle): ?>
            <li><?= e($libelle) ?> : <?= $tachesParStatut[$valeur] ?></li>
<?php endforeach; ?>
        </ul>

        <h2>Mes 5 prochaines tâches</h2>
<?php if (count($prochainesTaches) === 0): ?>
        <p>Aucune tâche à venir.</p>
<?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Liste</th>
                    <th>Statut</th>
                    <th>Échéance</th>
                </tr>
            </thead>
            <tbody>
<?php foreach ($prochainesTaches as $tache): ?>
                <tr>
                    <td><?= e($tache["titre"]) ?></td>
                    <td><a href="liste.php?id=<?= (int) $tache["liste_id"] ?>"><?= e($tache["liste_nom"]) ?></a></td>
                    <td><?= e(libelleStatut($tache["statut"])) ?></td>
                    <td><?= e($tache["echeance"]) ?></td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
<?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . "/includes/pied.php"; ?>
