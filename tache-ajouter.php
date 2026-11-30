<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$utilisateurId = reserverPage();

// La liste visée est dans l'adresse (?liste=3), pour l'affichage du formulaire comme pour son envoi
$listeId = (int) ($_GET["liste"] ?? 0);

// S6 : la liste doit appartenir à l'utilisateur
$liste = trouverListe($pdo, $listeId, $utilisateurId);
if ($liste === false) {
    require __DIR__ . "/includes/introuvable.php";
    exit;
}

$titre = "Ajouter une tâche";
$erreurs = [];
$titreTache = "";
$description = "";
$priorite = "normale";
$echeance = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titreTache = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priorite = $_POST["priorite"] ?? "";
    $echeance = trim($_POST["echeance"] ?? "");

    // S8 : vérification côté serveur
    $erreurs = verifierTache($titreTache, $description, $priorite, $echeance);

    if (count($erreurs) === 0) {
        // Description et échéance facultatives : vide => NULL dans la base
        ajouterTache(
            $pdo,
            $listeId,
            $titreTache,
            $description === "" ? null : $description,
            $priorite,
            $echeance === "" ? null : $echeance
        );
        ajouterMessage("succes", "La tâche a été ajoutée.");
        header("Location: liste.php?id=" . $listeId);   // S7
        exit;
    }
}

$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1>Ajouter une tâche</h1>
        <p>Liste : <?= e($liste["nom"]) ?> (<a href="liste.php?id=<?= $listeId ?>">retour</a>)</p>

<?php foreach ($erreurs as $erreur): ?>
        <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

        <form method="post" action="tache-ajouter.php?liste=<?= $listeId ?>">
            <p>
                <label for="titre">Titre :</label>
                <input type="text" id="titre" name="titre" value="<?= e($titreTache) ?>">
            </p>
            <p>
                <label for="description">Description (facultative) :</label><br>
                <textarea id="description" name="description" rows="4" cols="40"><?= e($description) ?></textarea>
            </p>
            <p>
                <label for="priorite">Priorité :</label>
                <select id="priorite" name="priorite">
<?php foreach (priorites() as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>"<?= $valeur === $priorite ? " selected" : "" ?>><?= e($libelle) ?></option>
<?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="echeance">Échéance (facultative) :</label>
                <input type="date" id="echeance" name="echeance" value="<?= e($echeance) ?>">
            </p>
            <button type="submit">Ajouter la tâche</button>
        </form>
<?php require __DIR__ . "/includes/pied.php"; ?>
