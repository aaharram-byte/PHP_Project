# Audit Sécurité : Location de Voiture EL BRAHMI

Périmètre : fichiers PHP des pages publiques, `includes/` et `sql/base.sql`.

| Point de sécurité | Fichier concerné | Statut | Correction faite |
|---|---|---|---|
| Requêtes préparées | `connexion.php`, `inscription.php`, `formulaire.php`, `supprimer.php` | Fait | PDO `prepare` / `execute` pour les données saisies |
| Échappement `e()` | Pages affichant des données | Fait | `e()` sur les données affichées |
| Validation serveur | `contact.php`, `inscription.php`, `formulaire.php` | Fait | Champs obligatoires et formats vérifiés |
| Jetons CSRF | Tous les formulaires POST | Fait | Jeton en session vérifié avec `hash_equals` |
| Contrôle d'accès | `includes/auth.php`, `vehicules.php`, `formulaire.php`, `supprimer.php` | Fait | `exigerAdmin()` (qui appelle `exigerConnexion()`), avec `exit` |
| Mots de passe hachés | `inscription.php`, `connexion.php` | Fait | `password_hash` et `password_verify` |
| Masquage des erreurs techniques | `includes/config.php`, `includes/db.php` | Fait | Erreurs journalisées, message générique pour la connexion |

## Limites connues
- Le formulaire de contact valide le message mais ne l'enregistre pas et ne l'envoie pas.
- Le catalogue et les nouveautés lisent encore `includes/donnees.php` ; les changements de la gestion n'y apparaissent pas.
- Pas de limite sur les tentatives de connexion.
- Les deux comptes de test utilisent le même mot de passe faible.
