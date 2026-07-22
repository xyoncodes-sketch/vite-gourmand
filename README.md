# Vite & Gourmand

Application web de commande de traiteur événementiel — **ECF Titre Professionnel
Développeur Web et Web Mobile (Studi)**.

Stack : **PHP 8 (PDO)** · **MySQL 8 / MariaDB** (relationnel) · **MongoDB**
(NoSQL, statistiques) · **Bootstrap 5** · JavaScript (fetch/AJAX).

> L'interface et le contenu sont en français. Le code et les commentaires
> internes sont en français également pour rester cohérents.

**Application en ligne : <https://my-project.alwaysdata.net>** ·
**Dépôt : <https://github.com/xyoncodes-sketch/vite-gourmand>**

## Fonctionnalités
- **Visiteur** : accueil (avis validés), catalogue de menus avec **filtres AJAX**
  (prix, thème, régime, personnes), fiche détaillée (conditions mises en avant).
- **Client** : inscription (politique de mot de passe, RGPD, e-mail de bienvenue),
  connexion, réinitialisation par e-mail, **commande** avec moteur de prix
  (livraison hors Bordeaux, remise ≥ 5 personnes au-dessus du minimum),
  suivi/annulation/modification, dépôt d'avis.
- **Employé** : gestion des commandes (filtres, **workflow de statuts** avec
  e-mails retour matériel/avis), annulation avec contact obligatoire,
  modération des avis, **CRUD** menus/plats/horaires.
- **Administrateur** : **statistiques NoSQL** (commandes/menu, CA filtrable),
  création/désactivation d'employés.

## Documentation (dossier `docs/`)
- [Documentation technique](docs/documentation-technique.md) — choix, **MCD**,
  cas d'utilisation, séquences (diagrammes Mermaid).
- [Déploiement](docs/deploiement.md) · [Sécurité](docs/securite.md)
- [Manuel d'utilisation](docs/manuel-utilisateur.md) · [Traçabilité QA](docs/qa-traceabilite.md)
- [Gestion de projet](docs/gestion-projet.md) — méthodologie, board Trello, workflow Git
- [Charte graphique](docs/charte-graphique.md) — palette, typographie, composants, maquettes

---

## Sommaire

- [Architecture du projet](#architecture-du-projet)
- [Prérequis](#prérequis)
- [Installation A — Docker (recommandé, tout-en-un)](#installation-a--docker-recommandé-tout-en-un)
- [Installation B — XAMPP (Windows)](#installation-b--xampp-windows)
- [Installation de l'extension MongoDB](#installation-de-lextension-mongodb)
- [Comptes de démonstration](#comptes-de-démonstration)
- [Vérification (health check)](#vérification-health-check)
- [Workflow Git](#workflow-git)

---

## Architecture du projet

```
/public          Racine web : index.php (front controller), assets, .htaccess
/src
  /Core          Router, View, Session, Csrf, Auth
  /Controllers   Contrôleurs HTTP
  /Models        Accès aux données (par entité)
  /Services      Database (PDO), Mongo, Mailer, OrderAnalytics
/config          config.php, bootstrap.php, routes.php
/database        schema.sql, seed.sql, mongo_seed.php
/templates       Vues PHP + partials (layout, header, footer)
/docs            Livrables de documentation (analyse, MCD, UML, charte…)
/tests           Checklist QA et tests
docker-compose.yml
```

---

## Prérequis

- **PHP ≥ 8.1** avec les extensions `pdo_mysql`, `mongodb`, `openssl`, `curl`.
- **MySQL 8** ou **MariaDB 10.4+**.
- **MongoDB 6/7** (local) **ou** un cluster **MongoDB Atlas** (gratuit).
- **Composer** (pour `mongodb/mongodb`, PHPMailer).
- *(Alternative)* **Docker Desktop** — fournit tout l'environnement.

---

## Installation A — Docker (recommandé, tout-en-un)

Fournit PHP + Apache, MySQL et MongoDB, et importe automatiquement le schéma
et les données au premier démarrage.

```bash
git clone <URL_DU_DEPOT> vite-gourmand
cd vite-gourmand
cp .env.example .env          # les valeurs par défaut conviennent à Docker
docker compose up -d          # 1er démarrage : quelques minutes (build extensions)
```

- Application : <http://localhost:8000>
- Health check : <http://localhost:8000/health>

Amorcer les statistiques NoSQL (facultatif, pour peupler les graphiques admin) :

```bash
docker compose exec app php database/mongo_seed.php
```

---

## Installation B — XAMPP (Windows)

1. **Démarrer** Apache et MySQL depuis le *XAMPP Control Panel*.

2. **Importer la base relationnelle** (via le client MySQL de XAMPP) :

   ```bash
   C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root vite_gourmand < database/seed.sql
   ```

   *(ou via phpMyAdmin : onglet « Importer » sur chacun des deux fichiers.)*

3. **Configurer l'environnement** :

   ```bash
   cp .env.example .env
   ```

   Les valeurs par défaut (`DB_USER=root`, `DB_PASS=` vide) correspondent à une
   installation XAMPP standard.

4. **Installer les dépendances Composer** (à la racine du projet) :

   ```bash
   composer install
   ```

5. **Installer l'extension MongoDB** — voir la section dédiée ci-dessous.

6. **Lancer l'application** avec le serveur intégré de PHP :

   ```bash
   C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
   ```

   Application : <http://127.0.0.1:8000> — Health : <http://127.0.0.1:8000/health>

   *(Alternative : placer le projet dans `C:\xampp\htdocs` et pointer le
   VirtualHost Apache sur le dossier `public/`.)*

---

## Installation de l'extension MongoDB

L'application relationnelle fonctionne sans MongoDB, mais les **statistiques
admin** l'exigent. Deux éléments sont nécessaires : l'**extension PHP** et un
**serveur MongoDB**.

### 1. Extension PHP `mongodb` (XAMPP, Windows)

1. Repérer votre build PHP :

   ```bash
   C:\xampp\php\php.exe -i | findstr "Thread Architecture Compiler"
   ```

   Ici : PHP 8.2, **Thread Safe (TS)**, **x64**, **VS16**.

2. Télécharger la DLL correspondante depuis
   <https://pecl.php.net/package/mongodb> → choisir *8.2 Thread Safe (TS) x64*.

3. Copier `php_mongodb.dll` dans `C:\xampp\php\ext\`.

4. Ajouter à `C:\xampp\php\php.ini` :

   ```ini
   extension=mongodb
   ```

5. Redémarrer Apache / relancer le serveur PHP, puis vérifier :

   ```bash
   C:\xampp\php\php.exe -m | findstr mongodb
   ```

### 2. Serveur MongoDB

- **Option locale** : installer *MongoDB Community Server*, qui écoute sur
  `mongodb://127.0.0.1:27017` (valeur par défaut de `MONGO_URI`).
- **Option Atlas** (aucune installation) : créer un cluster gratuit sur
  <https://www.mongodb.com/atlas>, puis renseigner dans `.env` :

  ```ini
  MONGO_URI=mongodb+srv://<user>:<pass>@<cluster>.mongodb.net
  MONGO_DB=vite_gourmand_stats
  ```

### 3. Amorcer et vérifier

```bash
C:\xampp\php\php.exe database/mongo_seed.php
```

Le script insère des événements de commande et affiche les agrégations
(« commandes par menu », « chiffre d'affaires par menu »).

---

## Comptes de démonstration

| Rôle           | Email                       | Mot de passe    |
|----------------|-----------------------------|-----------------|
| Administrateur | `admin@vite-gourmand.fr`    | `Admin@2026!`   |
| Employé        | `employe@vite-gourmand.fr`  | `Employe@2026!` |
| Client         | `client@vite-gourmand.fr`   | `Client@2026!`  |

> Ces identifiants sont fournis pour l'évaluation. Les mots de passe sont
> stockés hachés (`password_hash`, bcrypt).

---

## Vérification (health check)

`GET /health` renvoie un JSON confirmant l'état des dépendances :

```json
{
  "status": "healthy",
  "checks": {
    "app": "ok",
    "mysql": "ok",
    "mongo": "ok",
    "ext_mongodb": "ok",
    "composer_deps": "ok"
  }
}
```

`status: "healthy"` (HTTP 200) exige que MySQL **et** MongoDB répondent.

---

## Workflow Git

- Branches `main` (stable/production) et `develop` (intégration).
- Une branche par fonctionnalité : `feature/<nom>` → fusion dans `develop`
  après test.
- `develop` → `main` uniquement aux jalons déployables.
- Convention de commits : `feat:`, `fix:`, `docs:`, `refactor:`, `test:`,
  `chore:`.

Voir `IMPLEMENTATION_PLAN.md` pour le découpage complet en phases.
