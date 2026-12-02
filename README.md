# ToDoList

Application web de gestion de tâches (to-do list) en PHP, avec une base de données MySQL/MariaDB. Chaque utilisateur se connecte, puis gère ses propres listes de tâches.

Projet de BTS SIO 2 (option SLAM), partie 1 : PHP « classique » (chapitres 1 à 8 du cours). La partie 2 transformera la même application en architecture MVC.

## Prérequis

- WampServer (Apache, PHP 8.2 ou plus, MySQL ou MariaDB)
- Git

## Installation

1. Cloner le dépôt dans le dossier `www` de WampServer :

   ```
   cd C:\wamp64\www
   git clone https://github.com/NyloodzZ/ToDoList.git ToDoList
   ```

2. Démarrer WampServer, puis ouvrir phpMyAdmin (`http://localhost/phpmyadmin`).
3. Onglet **Importer** : choisir le fichier `sql/todolist.sql` et lancer l'import. Le script crée la base `todolist`, ses 3 tables et les données de test.
4. Vérifier les paramètres de connexion dans `includes/connexion-bdd.php` (par défaut : utilisateur `root`, mot de passe vide). Si MariaDB est le SGBD par défaut de WampServer et que MySQL écoute sur le port 3308, ajouter `port=3308;` dans le DSN.
5. Ouvrir `http://localhost/ToDoList/` dans le navigateur.

## Fonctionnalités

- Inscription, connexion et déconnexion (mots de passe enregistrés sous forme d'empreinte).
- Mes listes : création, renommage et suppression d'une liste (ses tâches sont supprimées avec elle).
- Tâches : ajout (titre, description, priorité, échéance), changement de statut, suppression.
- Page d'une liste : filtres par statut et priorité, recherche dans le titre, tri.
- Tableau de bord sur l'accueil : nombre de listes, tâches par statut, 5 prochaines tâches.

## Comptes de test

| Identifiant | Mot de passe     |
|-------------|------------------|
| alice       | alice-pass-2026  |
| bob         | bob-pass-2026    |

## Organisation du projet

```
ToDoList/
├── *.php       les pages : écrans (accueil, listes, liste, tâche à ajouter...) et pages d'action (liste-*, tache-*)
├── includes/   fichiers inclus par les pages (connexion, fonctions, gabarit)
├── css/        feuille de style
├── sql/        script de création de la base et données de test
└── docs/       cahier des charges, guide des étapes, dossier de compréhension
```

## Sécurité

Requêtes préparées partout, données échappées avant affichage, mots de passe hachés, identifiant de session renouvelé à la connexion, pages réservées, propriétaire vérifié à chaque lecture et modification, modifications en POST suivies d'une redirection, saisies vérifiées côté serveur, aucun détail technique affiché. L'endroit exact de chaque règle est indiqué dans `docs/ToDo List - dossier de compréhension.docx`.

## Avancement

- [x] Étape 1 : mise en place (base de données, connexion, gabarit)
- [x] Étape 2 : les comptes
- [x] Étape 3 : lire les listes et les tâches
- [x] Étape 4 : créer, modifier, supprimer
- [x] Étape 5 : filtres, recherche et tri
- [x] Étape 6 : tableau de bord
- [x] Étape 7 : relecture de sécurité et finalisation
