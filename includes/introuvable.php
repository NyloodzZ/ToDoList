<?php
declare(strict_types=1);

// Page "introuvable" : à inclure depuis une page, qui s'arrête ensuite avec exit.
// Elle est incluse après demarrage.php, donc la session et $pdo existent déjà.

http_response_code(404);

$titre = "Page introuvable";
$messages = recupererMessages();
?>
<?php require __DIR__ . "/entete.php"; ?>
        <h1>Page introuvable</h1>
        <p>La page demandée n'existe pas, ou vous n'y avez pas accès.</p>
        <p><a href="listes.php">Retour à mes listes</a></p>
<?php require __DIR__ . "/pied.php"; ?>
