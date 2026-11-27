<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$titre = "Inscription";
$erreurs = [];
$identifiant = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifiant = trim($_POST["identifiant"] ?? "");
    $mdp = $_POST["mdp"] ?? "";

    // Vérification de l'identifiant (règle S8, côté serveur)
    if ($identifiant === "") {
        $erreurs[] = "L'identifiant est obligatoire.";
    } elseif (strlen($identifiant) > 50) {
        $erreurs[] = "L'identifiant ne doit pas dépasser 50 caractères.";
    } elseif (trouverUtilisateurParIdentifiant($pdo, $identifiant) !== false) {
        $erreurs[] = "Cet identifiant est déjà pris.";
    }

    // Vérification du mot de passe
    if (strlen($mdp) < 8) {
        $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
    }

    // Aucune erreur : on enregistre, puis on redirige (règle S7)
    if (count($erreurs) === 0) {
        ajouterUtilisateur($pdo, $identifiant, password_hash($mdp, PASSWORD_DEFAULT));
        ajouterMessage("succes", "Compte créé : vous pouvez vous connecter.");
        header("Location: connexion.php");
        exit;
    }
}

$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1>Inscription</h1>

<?php foreach ($erreurs as $erreur): ?>
        <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

        <form method="post">
            <p>
                <label>Identifiant
                    <input type="text" name="identifiant" value="<?= e($identifiant) ?>">
                </label>
            </p>
            <p>
                <label>Mot de passe (8 caractères minimum)
                    <input type="password" name="mdp">
                </label>
            </p>
            <button type="submit">S'inscrire</button>
        </form>
<?php require __DIR__ . "/includes/pied.php"; ?>
