# Documentation de déploiement — Vite & Gourmand

Cible de production (toutes les briques en offre **gratuite**) :

| Composant            | Service                | Rôle                                   |
|----------------------|------------------------|----------------------------------------|
| Application PHP 8.2  | **AlwaysData** (FR)    | Hébergement web + Apache + HTTPS        |
| Base relationnelle   | **AlwaysData MySQL**   | Données métier (schema.sql + seed.sql)  |
| Base NoSQL           | **MongoDB Atlas** (M0) | Statistiques admin (commandes, CA)      |

> L'application lit toute sa configuration depuis des variables
> d'environnement (fichier `.env`). Aucun identifiant n'est écrit en dur ni
> versionné : `.env` est ignoré par Git.

---

## 1. Créer le cluster MongoDB Atlas (NoSQL)

1. Créer un compte gratuit sur <https://www.mongodb.com/atlas>.
2. **Build a Database → M0 (Free)**, choisir une région proche (ex. Paris / Frankfurt).
3. **Database Access** → créer un utilisateur (login + mot de passe) avec le
   rôle *Read and write to any database*.
4. **Network Access** → *Add IP Address* → `0.0.0.0/0` (autorise le serveur
   AlwaysData ; à restreindre en production réelle).
5. **Connect → Drivers → PHP** → copier la chaîne de connexion, de la forme :

   ```
   mongodb+srv://<user>:<password>@<cluster>.xxxxx.mongodb.net/?retryWrites=true&w=majority
   ```

Cette chaîne servira de valeur à `MONGO_URI`.

---

## 2. Créer l'hébergement AlwaysData (App + MySQL)

1. Créer un compte gratuit sur <https://www.alwaysdata.com> (offre *Public 100 Mo*).
2. **Bases de données → MySQL → Ajouter une base** : noter le **nom de la base**,
   l'**utilisateur**, le **mot de passe** et l'**hôte** (ex. `mysql-<compte>.alwaysdata.net`).
3. **Environnement → PHP** : sélectionner **PHP 8.2** et activer l'extension
   **mongodb** (section *Extensions* / directive `extension=mongodb`).
4. **Sites → Ajouter un site** :
   - Type : *PHP* (Apache).
   - **Racine (document root)** : `/vite-gourmand/public` (pointer sur le
     dossier `public/`, pas la racine du projet).
   - Nom de domaine : `<compte>.alwaysdata.net` (fourni gratuitement) — le
     HTTPS/SSL Let's Encrypt est automatique.

---

## 3. Déployer le code

Depuis l'accès **SSH** d'AlwaysData (`ssh <compte>@ssh-<compte>.alwaysdata.net`) :

```bash
cd ~
git clone https://github.com/<votre-compte>/vite-gourmand.git
cd vite-gourmand
php composer.phar install --no-dev --optimize-autoloader
# (ou : composer install  si Composer est disponible globalement)
```

*Alternative sans Git* : transférer le projet par **SFTP**, puis lancer
`composer install` en SSH.

---

## 4. Configurer l'environnement (.env de production)

Créer le fichier `.env` **sur le serveur** (jamais versionné) :

```bash
cp .env.example .env
nano .env
```

Renseigner les valeurs de production :

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<compte>.alwaysdata.net
SESSION_SECURE=true

# MySQL AlwaysData
DB_HOST=mysql-<compte>.alwaysdata.net
DB_PORT=3306
DB_NAME=<compte>_vitegourmand
DB_USER=<compte>_vg
DB_PASS=********

# MongoDB Atlas
MONGO_URI=mongodb+srv://<user>:<password>@<cluster>.xxxxx.mongodb.net/?retryWrites=true&w=majority
MONGO_DB=vite_gourmand_stats

# Mailer (SMTP AlwaysData ou service tiers)
MAIL_TO_DISK=false
MAIL_HOST=smtp-<compte>.alwaysdata.net
MAIL_PORT=587
MAIL_USER=<votre-adresse@compte.alwaysdata.net>
MAIL_PASS=********
MAIL_ENCRYPTION=tls
```

> ⚠️ En production, `.env` **doit** exister : l'application se rabat sinon sur
> `.env.example` (valeurs locales). Ne comptez pas uniquement sur des variables
> d'environnement système.

---

## 5. Importer la base relationnelle

Via **phpMyAdmin** (lien dans l'admin AlwaysData) ou en SSH :

```bash
mysql -h mysql-<compte>.alwaysdata.net -u <compte>_vg -p <compte>_vitegourmand < database/schema.sql
mysql -h mysql-<compte>.alwaysdata.net -u <compte>_vg -p <compte>_vitegourmand < database/seed.sql
```

> `schema.sql` commence par `DROP DATABASE / CREATE DATABASE`. Sur un hébergement
> mutualisé où la base est déjà créée, retirer ces deux lignes et exécuter
> uniquement les `CREATE TABLE` dans la base fournie.

Puis amorcer les statistiques NoSQL :

```bash
php database/mongo_seed.php
```

---

## 6. Vérifier le déploiement

1. Ouvrir `https://<compte>.alwaysdata.net/health` → doit renvoyer
   `"status": "healthy"` (mysql **et** mongo à `ok`).
2. Ouvrir la page d'accueil et se connecter avec le compte administrateur
   (`admin@vite-gourmand.fr` / `Admin@2026!`).
3. Tester en navigation privée que l'URL publique fonctionne (HTTPS actif).

---

## 7. Mise à jour (déploiements suivants)

```bash
cd ~/vite-gourmand
git pull
php composer.phar install --no-dev --optimize-autoloader
```

Le workflow Git reste : `feature/*` → `develop` → **`main`** (fusion sur `main`
uniquement pour les jalons déployables), puis `git pull` côté serveur sur `main`.
