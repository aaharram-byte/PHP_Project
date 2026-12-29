# Location de Voiture EL BRAHMI

Application web PHP/MySQL de location de voitures destinée aux clients, membres et administrateurs (projet Séance 11).

## Équipe
- Ali Aharram — infrastructure backend, base de données (`sql/base.sql`), sécurité et correctifs PHP
- Ilyass El Brahmi — intégration, pages et collaboration Git
- Moncef Taha — documentation, tests fonctionnels et validation finale

## Fonctionnalités
- Visiteur : consultation de l'accueil, à propos, catalogue (`catalogue.php`), nouveautés (`nouveautes.php`) et formulaire de contact (`contact.php`).
- Membre connecté : accès aux fonctionnalités réservées aux membres authentifiés.
- Administrateur : gestion et contrôle d'accès selon les rôles.

## Installation locale (XAMPP)
1. Cloner le dépôt dans le dossier de travail (`PHP_Project` / `minisite`).
2. Démarrer **Apache** et **MySQL** dans XAMPP.
3. Créer la base `location_voitures` (`utf8mb4_unicode_ci`) dans phpMyAdmin et importer `sql/base.sql`.
4. Vérifier la connexion PDO dans `includes/config.php` (`root` sans mot de passe en local).
5. Ouvrir l'application dans le navigateur.

## Comptes de test
- Administrateur : `admin@elbrahmi.ma` (vérifier le mot de passe associé au hash dans `sql/base.sql` / auth PHP)
- Membre : `membre@elbrahmi.ma` (vérifier le mot de passe associé au hash dans `sql/base.sql` / auth PHP)
