# Audit Sécurité & Qualité — Location de Voiture EL BRAHMI

## Périmètre vérifié
- Dépôt : `aaharram-byte/PHP_Project` (branche `main`)
- Base de données : `location_voitures` (`sql/base.sql`, 3 tables avec relation 1-N `categories` -> `vehicules` + `utilisateurs`)
- Pages contrôlées : `index.php`, `catalogue.php`, `nouveautes.php`, `apropos.php`, `contact.php` et dossiers `includes/`, `css/`, `sql/`

## Points validés
- **Base de données & import** : script `sql/base.sql` importé et vérifié sur une base vide (`test_import`) sans erreur.
- **Stabilité PHP** : ajout d'une protection contre la division par zéro dans `catalogue.php` et correction de l'accord dans `nouveautes.php`.
- **Hygiène Git & secrets** : `.gitignore` actif pour exclure les fichiers temporaires, dossiers IDE/dépendances et configurations locales sensibles (`includes/config.local.php`).
- **Exigences applicatives (à confirmer dans le code de l'équipe)** : requêtes PDO préparées, jetons CSRF sur les formulaires, hachage `password_hash` et contrôle d'accès par rôle (`membre` / `admin`).

## Points restants / Vigilance
- Vérifier que les identifiants de test documentés dans `README.md` correspondent bien aux mots de passe attendus par le module d'authentification.
- Maintenir des messages de commit explicites et vérifier l'accès public via une fenêtre privée avant le rendu final.
