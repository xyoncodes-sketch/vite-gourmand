# Matrice de traçabilité des exigences (QA) — Vite & Gourmand

État vérifié en local (application pointant sur les BDD distantes) et sur le
déploiement <https://my-project.alwaysdata.net>.

Légende : ✅ vérifié · ⚙️ automatisé (`tests/`).

| #  | Exigence | Phase | État |
|----|----------|-------|------|
| 1  | Accueil : présentation + équipe + avis validés | 5 | ✅ |
| 2  | Navigation : accueil / menus / connexion / contact | 5 | ✅ |
| 3  | Footer : horaires lun–dim + mentions légales + CGV | 5,10 | ✅ |
| 4  | Menu : tous attributs (thème, plats, allergènes, régime, conditions, stock, galerie) | 3,5 | ✅ |
| 5  | Liste des menus visible connecté + non connecté | 5 | ✅ |
| 6  | Filtres (prix max/plage/thème/régime/personnes) en **AJAX** sans rechargement | 5 | ✅ |
| 7  | Vue détail : tous les champs + conditions mises en avant | 5 | ✅ |
| 8  | Inscription + politique de mot de passe (≥10, spécial/maj/min/chiffre) | 4 | ✅ ⚙️ |
| 9  | E-mail de bienvenue automatique à l'inscription | 4 | ✅ |
| 10 | Connexion (e-mail) + réinitialisation par e-mail | 4 | ✅ |
| 11 | Formulaire commande auto-rempli ; menu pré-positionné | 6 | ✅ |
| 12 | Livraison 5 € + 0,59 €/km hors Bordeaux | 6 | ✅ ⚙️ |
| 13 | Minimum de personnes imposé ; −10 % si ≥5 au-dessus du minimum | 6 | ✅ ⚙️ |
| 14 | Récapitulatif du prix avant validation ; e-mail de confirmation | 6 | ✅ |
| 15 | Utilisateur : voir ses commandes, modifier ses infos | 7 | ✅ |
| 16 | Annulation possible jusqu'à « accepté » ; modification sauf le menu | 7 | ✅ |
| 17 | Suivi de commande avec statuts + horodatage après « accepté » | 7 | ✅ |
| 18 | À « terminée » : e-mail pour laisser un avis (1–5 + commentaire) | 7,8 | ✅ |
| 19 | Employé : CRUD menus / plats / horaires | 8 | ✅ |
| 20 | Pas d'annulation/modif sans contact client (motif + méthode) | 8 | ✅ |
| 21 | Filtre commandes par statut / client | 8 | ✅ |
| 22 | Tous les statuts + e-mail retour matériel 600 €/10 j + logique « terminée » | 8 | ✅ |
| 23 | Employé valide/refuse les avis (→ accueil) | 8 | ✅ |
| 24 | Admin crée un employé (mot de passe **non** envoyé par e-mail) | 9 | ✅ |
| 25 | Admin désactive un compte employé | 9 | ✅ |
| 26 | Admin ne peut pas être créé depuis l'application | 9 | ✅ |
| 27 | Admin fait tout ce que fait un employé | 9 | ✅ |
| 28 | Graphique commandes par menu depuis **NoSQL** | 9 | ✅ |
| 29 | Chiffre d'affaires par menu avec filtres menu + période | 9 | ✅ |
| 30 | Formulaire de contact → e-mail à l'entreprise | 10 | ✅ |
| 31 | Conformité RGPD sur les formulaires de données personnelles | 4,11 | ✅ |
| 32 | Accessibilité RGAA | 11 | ✅ |
| 33 | Déployé, en ligne, fonctionnel (HTTPS) | 13 | ✅ |
| 34 | Dépôt public + tous les livrables de documentation | 14 | ✅ |

## Parcours testés de bout en bout
- **Visiteur** : accueil → menus → filtres AJAX → détail → invite à se connecter.
- **Client** : inscription → e-mail bienvenue → commande (min. personnes, remise,
  livraison hors Bordeaux) → confirmation → suivi → modification → avis.
- **Employé** : gestion commandes → cycle complet de statuts → e-mail retour
  matériel → modération d'avis → CRUD catalogue.
- **Admin** : statistiques NoSQL (commandes/menu, CA filtré) → création employé
  (sans mot de passe) → désactivation.

## Tests automatisés
- `tests/pricing_test.php` — moteur de tarification (Bordeaux, hors Bordeaux,
  remise, seuil, minimum imposé). `php tests/pricing_test.php` → tous verts.
