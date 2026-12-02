## SvxReflector Live v1.0.35

### Nouveautés
- **Compteur « Connectée depuis »** (Qualité de la passerelle) régulier : plus de secondes qui sautent ou ralentissent.
- **Page Mumble** : « Hors ligne » en rouge, « En ligne » en vert dans l'historique ; durées sans les secondes (ex. `9h 46m`) ; **salon** de chaque personne connectée (« Salon : Root »), déduit des déplacements du log Mumble.
- **Bannière d'accueil** : informations de connexion au reflector (indicatif libre, mot de passe `USER` en majuscules). Disparaît après 10 s ; la croix la ferme pour toute la journée.
- **Message « mot de passe refusé »** réservé à la personne concernée (même adresse IP), retiré dès que la connexion réussit.
- **Bouton Déconnexion masqué** quand l'accès est libre (`ENABLE_AUTH = false`).
- **Historique Mumble** : colonnes « Date et heure » et « État ».
- **Notes de version** : l'historique local s'affiche si la version installée est plus récente que la dernière release GitHub.

### Nouveaux réglages (`config.php`)
```php
define('MUMBLE_SHOW_USER_CHANNEL', true);  // ligne « Salon : … »
define('AUTH_ALERT_ENABLE', true);
define('AUTH_ALERT_MIN', 5);
define('AUTH_ALERT_TEXT', 'mot de passe refusé : le mot de passe est USER, en majuscules.');
define('AUTH_ALERT_TRUST_PROXY', false);
define('WELCOME_ENABLE', true);
define('WELCOME_SEC', 10);
define('WELCOME_TITLE', 'Se connecter au reflector');
define('WELCOME_LINES', ['Indicatif : libre', 'Mot de passe : USER (en majuscules, bien respecter)']);
```
Si ces lignes manquent dans votre `config.php`, les valeurs par défaut sont utilisées (`include/defaults_tg.php`).

### Mise à jour
1. Décompresser `svx_dashboard.zip`, puis `sudo ./install.sh --update`.
2. Votre `config.php` et votre `version.txt` sont conservés.

Conçu par **FRS077 Romuald** pour **RNFA** – https://rnfa.fr
