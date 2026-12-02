<?php
/**
 * fichier changelog.php
 * Historique des versions affiché sur la page Nouveautés (une ligne par nouveauté, sans détail technique).
 * À compléter à chaque mise à jour : la plus récente en premier.
 */
return [
    ['1.0.35', '2026-12-02', ['Page Mumble : compteur « Connectée depuis » régulier (plus de secondes qui sautent ou ralentissent)']],
    ['1.0.34', '2026-12-02', ['Page Mumble : « Hors ligne » en rouge, durées sans les secondes, salon de chaque personne connectée']],
    ['1.0.33', '2026-12-02', ['Page Mumble : colonnes « Date et heure » et « État » (en ligne / hors ligne) à la place de « Dernière connexion » et « Dernier départ »', 'Notes de version : affichage de l\'historique local quand la version installée est plus récente que la dernière release GitHub']],
    ['1.0.32', '2026-12-02', ['Bouton Déconnexion masqué quand l\'accès est libre (ENABLE_AUTH = false)', 'Le message « mot de passe refusé » disparaît dès que la station se connecte correctement']],
    ['1.0.31', '2026-12-02', ['Bannière d\'accueil : informations de connexion au reflector (indicatif libre, mot de passe USER en majuscules), disparaît après 10 s ou avec la croix pour toute la journée', 'Message « mot de passe refusé » réservé à la personne concernée (même adresse IP)']],
    ['1.0.29', '', ['Statistiques : analyse des temps de parole sur 30 jours (records, évolution par station, total par jour)', 'Cartes du jour avec le meilleur indicatif et la variation par rapport à hier', 'Les PTT de moins de 2 secondes ne sont plus comptés dans les statistiques', 'Indicatifs masqués (balises) : liste modifiable depuis l\'administration']],
    ['1.0.28', '2026-11-25', ['Boutons de l\'en-tête réorganisables (bouton ✥), date, météo et Déconnexion restent fixes', 'Dernière personne à avoir parlé : badge PTT retiré']],
    ['1.0.27', '2026-11-25', ['Page « Nouveautés » : fonctionnalités et historique des versions', 'Point rouge discret dans le pied de page quand une nouvelle version est publiée sur GitHub']],
    ['1.0.26', '2026-11-25', ['Installation automatique : install.sh (Apache ou Nginx, PHP 8.x), dans /var/www/html']],
    ['1.0.23', '2026-11-25', ['Signature du pied de page protégée']],
    ['1.0.22', '2026-11-25', ['Météo discrète dans l\'en-tête : température, lever / coucher du soleil, icône', 'Noms des TG : 59 principal, 62 dégagement, 100 SSTV, 101 Packet APRS, 102 Test']],
    ['1.0.19', '2026-11-25', ['Pied de page identique sur toutes les pages, avec lien vers rnfa.fr', 'Carte « Dernière station connectée »']],
    ['1.0.18', '2026-11-25', ['Page Serveur : processeur, température, mémoire, disque, réseau, temps de service', 'Ligne « Serveur » sur la page principale']],
    ['1.0.17', '2026-11-25', ['Page Talkgroupes : stations présentes sur chaque TG, alerte hors TG principal', 'Bouton FreeDMR à côté de Mumble']],
    ['1.0.10', '2026-11-23', ['Version validée : stations actives, transmissions, carte, statistiques, Mumble, log, administration']],
];
