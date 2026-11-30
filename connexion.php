<?php
declare(strict_types=1);

// ---------- Traitement ----------
require_once __DIR__ . "/includes/demarrage.php";

$titre = "Connexion";
$erreur = "";
$identifiant = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifiant = trim($_POST["identifiant"] ?? "");
    $mdp = $_POST["mdp"] ?? "";

    $utilisateur = trouverUtilisateurParIdentifiant($pdo, $identifiant);

    // Un seul message pour les deux cas d'échec (cahier des charges, F2)
    if ($utilisateur === false || !password_verify($mdp, $utilisateur["mdp_hash"])) {
        $erreur = "Identifiant ou mot de passe incorrect.";
    } else {
        // Connexion réussie : nouvel identifiant de session (règle S4), puis on mémorise l'utilisateur
        session_regenerate_id(true);
        $_SESSION["utilisateur_id"] = (int) $utilisateur["id"];
        $_SESSION["utilisateur_identifiant"] = $utilisateur["identifiant"];
        header("Location: index.php");
        exit;
    }
}

$messages = recupererMessages();
?>
<?php require __DIR__ . "/includes/entete.php"; ?>
        <h1>Connexion</h1>

<?php if ($erreur !== ""): ?>
        <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

        <form method="post">
            <p>
                <label>Identifiant
                    <input type="text" name="identifiant" value="<?= e($identifiant) ?>">
                </label>
            </p>
            <p>
                <label>Mot de passe
                    <input type="password" name="mdp">
                </label>
            </p>
            <button type="submit">Se connecter</button>
        </form>

        <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
<?php require __DIR__ . "/includes/pied.php"; ?>