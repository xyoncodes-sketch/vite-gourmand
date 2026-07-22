# Gestion de projet — Vite & Gourmand

**Outil de gestion de projet (Trello) : `<COLLER_ICI_LE_LIEN_PUBLIC_DU_BOARD>`**

> Remplacez le lien ci-dessus par l'URL publique de votre board Trello, puis
> reportez ce même lien dans l'en-tête de la copie à rendre.

## 1. Méthodologie

Le projet a été conduit de façon **itérative et incrémentale**, avec un
découpage en **14 phases** livrables (analyse → base de données → fonctionnalités
par acteur → accessibilité/sécurité → tests → déploiement → documentation).
Chaque phase possède un objectif clair et une **Definition of Done** (fonctionne
sur l'environnement déployé, validation serveur, requêtes préparées, accessible,
responsive, testée).

Le suivi visuel est assuré par un **board Trello de type Kanban** :

| Liste | Rôle |
|-------|------|
| **Backlog** | Idées et exigences non planifiées |
| **À faire** | Tâches de la phase en préparation |
| **En cours** | Tâche en cours de réalisation |
| **Terminé** | Tâches validées (DoD atteinte) |

## 2. Découpage en phases (jalons)

1. Analyse & conception (cahier des charges, MCD, maquettes)
2. Environnement, échafaudage & outillage
3. Couche base de données (relationnel + NoSQL)
4. Authentification, autorisation, RGPD
5. Front-office public (accueil, menus, filtres AJAX, détail)
6. Système de commande & moteur de tarification
7. Espace utilisateur
8. Espace employé
9. Espace administrateur (+ statistiques NoSQL)
10. Contact & pages légales
11. Accessibilité (RGAA), responsive, durcissement sécurité
12. Tests & recette (matrice de traçabilité)
13. Déploiement
14. Livrables de documentation

**Jalons de release :** `v0.1.0` (phases 1–3 en ligne : socle + base de données),
`v1.0.0` (application complète).

## 3. Workflow Git

- Branches **`main`** (production) et **`develop`** (intégration).
- **Une branche par fonctionnalité** (`feature/<nom>`) créée depuis `develop`,
  fusionnée dans `develop` après validation de la DoD (merge `--no-ff`).
- `develop` → `main` uniquement aux jalons déployables, avec **tag** de version.
- **Commits conventionnels** : `feat:`, `fix:`, `docs:`, `chore:`, `refactor:`,
  `test:`.

## 4. Outils

- **Trello** — suivi des tâches (board ci-dessus).
- **Git / GitHub** — versionnement, dépôt public, historique par fonctionnalité.
- **Claude Code** — assistance au développement.
- **XAMPP** (local) + **AlwaysData** & **MongoDB Atlas** (production).

---

## Annexe — Contenu du board (à coller dans Trello)

Astuce Trello : dans une liste, cliquez **« Ajouter une carte »**, **collez**
tout le bloc ci-dessous d'un coup, puis confirmez **« Créer N cartes »** — chaque
ligne devient une carte. Toutes les cartes ci-dessous vont dans la liste
**« Terminé »** (le projet est achevé).

```
Phase 1 — Analyse des besoins & cahier des charges
Phase 1 — Modèle conceptuel de données (MCD)
Phase 1 — Diagrammes UML (cas d'utilisation, séquence)
Phase 1 — Charte graphique (palette, polices)
Phase 2 — Initialisation du dépôt (main + develop, .gitignore)
Phase 2 — Structure du projet & front controller + routeur
Phase 2 — Connexions PDO (MySQL) et MongoDB + /health
Phase 3 — schema.sql (tables, clés, contraintes)
Phase 3 — seed.sql (rôles, admin, menus, données de démo)
Phase 3 — Collection NoSQL + service d'analytics
Phase 4 — Inscription (politique de mot de passe, RGPD, e-mail bienvenue)
Phase 4 — Connexion & réinitialisation par e-mail
Phase 4 — RBAC + socle de sécurité (CSRF, sessions, throttling)
Phase 5 — Page d'accueil (présentation, avis validés)
Phase 5 — Liste des menus + filtres dynamiques (AJAX)
Phase 5 — Détail d'un menu (conditions mises en avant)
Phase 6 — Formulaire de commande (auto-remplissage, menu pré-positionné)
Phase 6 — Moteur de tarification (livraison, remise, minimum)
Phase 6 — Persistance + décrément stock + événement Mongo + e-mail
Phase 7 — Liste et détail des commandes + suivi des statuts
Phase 7 — Annulation / modification (menu verrouillé)
Phase 7 — Dépôt d'avis (modération)
Phase 8 — Gestion des commandes + filtres statut/client
Phase 8 — Workflow des statuts + e-mail retour matériel (600 €)
Phase 8 — Annulation avec contact client obligatoire
Phase 8 — Modération des avis
Phase 8 — CRUD menus / plats / horaires
Phase 9 — Statistiques NoSQL (commandes par menu, CA filtrable)
Phase 9 — Création de compte employé (mot de passe non envoyé)
Phase 9 — Activation / désactivation de compte
Phase 10 — Formulaire de contact (e-mail entreprise + accusé)
Phase 10 — Mentions légales & CGV (clause 600 €)
Phase 11 — Accessibilité RGAA & responsive
Phase 11 — Durcissement sécurité + docs/securite.md
Phase 12 — Recette : matrice de traçabilité (34 exigences)
Phase 13 — Déploiement AlwaysData + MongoDB Atlas
Phase 14 — Documentation (README, manuel, technique, déploiement)
```
