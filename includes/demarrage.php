<?php
declare(strict_types=1);

// Fichier de démarrage commun : inclus en toute première ligne de chaque page.

// 1) Démarre (ou reprend) la session. Doit venir avant tout affichage.
session_start();

// 2) Ne jamais afficher les erreurs PHP au visiteur (règle S10) : elles vont dans le journal.
ini_set("display_errors", "0");

// 3) Charge ce dont toutes les pages ont besoin.
require_once __DIR__ . "/fonctions.php";
require_once __DIR__ . "/requetes.php";
require_once __DIR__ . "/connexion-bdd.php";
