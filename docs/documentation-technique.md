# Documentation technique — Vite & Gourmand

## 1. Réflexion technique (choix des technologies)

| Choix | Justification |
|-------|---------------|
| **PHP 8 + PDO** (sans framework) | Stack de référence de l'ECF ; démontre la maîtrise du SQL et de PDO (requêtes préparées). Léger à déployer sur hébergement mutualisé (AlwaysData). |
| **MySQL / MariaDB** | Base **relationnelle** pour les données métier fortement structurées (utilisateurs, menus, commandes, relations n..n). Intégrité référentielle via clés étrangères. |
| **MongoDB** (Atlas) | Base **NoSQL** exigée par le sujet pour les **statistiques** (commandes/menu, CA). Le modèle documentaire et les agrégations conviennent aux événements de commande. |
| **Bootstrap 5** | Mise en page responsive rapide et accessible. |
| **JavaScript (fetch/AJAX)** | Filtrage dynamique des menus et récapitulatif de prix en direct, sans rechargement. |
| **Chart.js** | Rendu des graphiques du tableau de bord admin. |

Architecture : **front controller** (`public/index.php`) + routeur simple, séparation
**MVC** (contrôleurs `src/Controllers`, modèles `src/Models`, vues `templates/`),
services transverses (`Database`, `Mongo`, `Mailer`, `Pricing`, `OrderAnalytics`).

## 2. Configuration de l'environnement
Voir [`README.md`](../README.md) (installation locale, XAMPP/Docker) et
[`docs/deploiement.md`](deploiement.md) (production AlwaysData + MongoDB Atlas).

## 3. Modèle conceptuel de données (MCD / diagramme de classes)

```mermaid
erDiagram
    role ||--o{ utilisateur : "a"
    utilisateur ||--o{ commande : "passe"
    utilisateur ||--o{ avis : "rédige"
    menu ||--o{ commande : "concerne"
    commande ||--o{ commande_statut_historique : "historise"
    commande ||--o| avis : "reçoit"
    menu ||--o{ menu_image : "illustre"
    menu }o--o{ plat : "menu_plat"
    menu }o--o{ theme : "menu_theme"
    menu }o--o{ regime : "menu_regime"
    plat }o--o{ allergene : "plat_allergene"

    utilisateur {
        int id PK
        int role_id FK
        string nom
        string prenom
        string email UK
        string mot_de_passe
        string gsm
        bool actif
        bool consentement_rgpd
    }
    menu {
        int id PK
        string titre
        decimal prix_par_personne
        int nb_personnes_min
        text conditions
        int quantite_restante
        bool actif
    }
    commande {
        int id PK
        int utilisateur_id FK
        int menu_id FK
        int nb_personnes
        decimal prix_total
        enum statut
        bool pret_materiel
        bool retour_materiel
    }
    avis {
        int id PK
        int commande_id FK
        int note
        enum statut
    }
```

*(La table `contact_message` et le référentiel `horaire` complètent le schéma —
voir `database/schema.sql`.)*

## 4. Diagramme de cas d'utilisation

```mermaid
flowchart LR
    V([Visiteur]); U([Client]); E([Employé]); A([Administrateur])
    V --- consulterMenus[Consulter/filtrer les menus]
    V --- sinscrire[S'inscrire]
    U --- commander[Passer commande]
    U --- suivre[Suivre / modifier / annuler]
    U --- avis[Déposer un avis]
    E --- gererCommandes[Gérer commandes & statuts]
    E --- crudCatalogue[CRUD menus/plats/horaires]
    E --- modererAvis[Modérer les avis]
    A --- statsNoSQL[Statistiques NoSQL]
    A --- gererEmployes[Gérer les employés]
    A --- gererCommandes
    A --- crudCatalogue
```

## 5. Diagramme de séquence — passer une commande

```mermaid
sequenceDiagram
    actor U as Client
    participant W as Application (PHP)
    participant P as Pricing
    participant DB as MySQL
    participant M as MongoDB
    participant Mail as Mailer
    U->>W: GET /commander?menu=ID
    W-->>U: Formulaire pré-rempli
    U->>W: saisie (POST /commander/devis)
    W->>P: compute(prix, min, nb, ville, km)
    P-->>W: récapitulatif (menu, remise, livraison)
    W-->>U: prix en direct (JSON)
    U->>W: POST /commander (validation + CSRF)
    W->>P: recalcul serveur (autoritaire)
    W->>DB: INSERT commande + historique, décrément stock (transaction)
    W->>M: enregistrer événement "created"
    W->>Mail: e-mail de confirmation
    W-->>U: redirection vers le suivi de commande
```

## 6. Workflow des statuts de commande

```mermaid
stateDiagram-v2
    [*] --> en_attente
    en_attente --> accepte
    en_attente --> annulee
    accepte --> en_preparation
    en_preparation --> en_cours_livraison
    en_cours_livraison --> livre
    livre --> terminee : sans matériel
    livre --> attente_retour_materiel : matériel prêté
    attente_retour_materiel --> terminee : matériel rendu
    terminee --> [*]
    annulee --> [*]
```

## 7. Déploiement
Procédure complète : [`docs/deploiement.md`](deploiement.md). Résumé :
AlwaysData (PHP 8.2 + MySQL) + MongoDB Atlas, mise à jour par
`git pull && composer install --no-dev`.

## 8. Sécurité
Voir [`docs/securite.md`](securite.md).
