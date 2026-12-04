# symfony-for-sale

## Auteur(s)
* [ORELLANA] [Louis]
* [PARPETTE] [Mathis]

## Installation / Configuration

Voici les étapes nécessaires pour installer, configurer et lancer ce projet sur votre environnement local :

## Scripts et Qualité du code

Ce projet intègre plusieurs outils de qualité de code configurés via Composer. Vous pouvez exécuter les commandes suivantes à la racine du projet :

| Commande                     | Description |
|------------------------------|---|
| `composer start`             | Lance le serveur web Symfony local sans limite de temps. |
| `composer test`              | Lance **tous** les outils de vérification (PHP CS Fixer, PHPStan, Twig CS, Lint YAML). |
| `composer fix`               | Lance **toutes** les corrections automatiques de style de code (PHP et Twig). |
| `composer test:csfixer`      | Vérifie le formatage du code PHP (Dry-run). |
| `composer fix:csfixer`       | Corrige automatiquement le formatage du code PHP. |
| `composer test:phpstan`      | Analyse le code PHP pour détecter les erreurs potentielles. |
| `composer test:twig`         | Vérifie le formatage des templates Twig. |
| `composer fix:twig`          | Corrige automatiquement le formatage des templates Twig. |
| `composer test:yaml`         | Vérifie la syntaxe des fichiers de configuration YAML (`config/`). |
| `composer db`                | Crée la base de données, exécute les migrations et charge les fixtures. |
| `composer test:codeception`  | Lance les tests d'acceptation avec Codeception. |
**1. Récupération du projet**
Clonez le dépôt Git sur votre machine :
```bash
git clone <https://iut-info.univ-reims.fr/gitlab/parp0006/symfony-for-sale.git>
cd <symfony-for-sale>

'email' => 'admin@example.com',
'roles' => ['ROLE_ADMIN'],
'password' => password_hash('test', PASSWORD_DEFAULT),
'firstName' => 'Admin',
'lastName' => 'A1',

'email' => 'admin2@example.com',
'roles' => ['ROLE_ADMIN'],
'password' => password_hash('test', PASSWORD_DEFAULT),
'firstName' => 'Admin2',
'lastName' => 'A2',

'email' => 'user@example.com',
'roles' => ['ROLE_USER'],
'password' => password_hash('test', PASSWORD_DEFAULT),
'firstName' => 'User',
'lastName' => 'U1',

'email' => 'user2@example.com',
'roles' => ['ROLE_USER'],
'password' => password_hash('test', PASSWORD_DEFAULT),
'firstName' => 'User2',
'lastName' => 'U2',

'roles' => ['ROLE_USER'],
'password' => password_hash('test', PASSWORD_DEFAULT)

