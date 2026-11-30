<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/demarrage.php";

// On vide les données de la session, puis on détruit la session
$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;