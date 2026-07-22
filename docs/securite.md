# Dispositifs de sécurité — Vite & Gourmand

Ce document décrit les mesures de sécurité mises en œuvre dans l'application,
côté formulaires, front-end et back-end (base de la partie « sécurité » de la copie).

## 1. Authentification & mots de passe
- Mots de passe **hachés** avec `password_hash()` (bcrypt via `PASSWORD_DEFAULT`) —
  jamais stockés ni envoyés en clair. Vérification par `password_verify()`.
- **Politique de mot de passe** imposée côté client (`pattern` HTML) **et** côté
  serveur (`Validator::password`) : ≥ 10 caractères, 1 majuscule, 1 minuscule,
  1 chiffre, 1 caractère spécial.
- **Réinitialisation** par jeton aléatoire (`random_bytes(32)`), stocké **haché**
  (SHA-256) en base, avec expiration à 1 heure et usage unique.
- L'e-mail de création de compte employé **ne contient jamais** le mot de passe.

## 2. Contrôle d'accès (RBAC)
- Rôles `utilisateur`, `employe`, `administrateur` vérifiés **côté serveur** sur
  chaque route protégée (`Auth::requireLogin` / `Auth::requireRole`).
- L'administrateur hérite des droits employé ; la création d'un compte
  administrateur depuis l'application est **impossible** (rôle figé à `employe`).
- Vérification de propriété : un client ne peut consulter/modifier que **ses**
  commandes (contrôle `utilisateur_id`).

## 3. Protection des formulaires
- **Jeton CSRF** (`random_bytes`, comparaison `hash_equals`) sur **tous** les
  formulaires POST ; rejet en HTTP 419 si absent/invalide.
- **Validation serveur** systématique de toutes les entrées (`Validator`).
- **Anti-brute force** : limitation du nombre de tentatives de connexion et de
  réinitialisation (`Throttle`, 5 essais / 15 min par IP).
- Messages volontairement neutres à la connexion et à la réinitialisation pour
  éviter l'**énumération des comptes**.

## 4. Injection SQL
- **100 % des requêtes** passent par **PDO avec requêtes préparées** et
  paramètres liés — aucune concaténation d'entrée utilisateur dans le SQL.
- `PDO::ATTR_EMULATE_PREPARES = false` (vraies requêtes préparées côté serveur).

## 5. XSS (Cross-Site Scripting)
- Échappement de **toutes** les sorties dynamiques via `View::e()`
  (`htmlspecialchars`, `ENT_QUOTES`, UTF-8).
- **Content-Security-Policy** restrictive (self + jsDelivr) limitant les sources
  de scripts/styles.

## 6. Sessions
- Cookies de session **`HttpOnly`**, **`SameSite=Lax`**, **`Secure`** en production.
- **Régénération de l'identifiant de session** à la connexion et à la déconnexion
  (anti fixation de session).

## 7. En-têtes HTTP de sécurité (`public/.htaccess`)
- `Content-Security-Policy`, `X-Content-Type-Options: nosniff`,
  `X-Frame-Options: SAMEORIGIN` (anti-clickjacking),
  `Referrer-Policy`, `Permissions-Policy`,
  `Strict-Transport-Security` (HSTS).

## 8. Transport & configuration
- **HTTPS** forcé en production (redirection 301, HSTS) — certificat Let's Encrypt.
- Secrets (identifiants BDD, URI MongoDB, SMTP) uniquement dans `.env`
  **non versionné** (`.gitignore`).
- `APP_DEBUG=false` en production : aucune stack trace exposée à l'utilisateur.

## 9. RGPD
- Consentement explicite (case à cocher) à l'inscription, lié à la
  [politique de confidentialité](/politique-confidentialite).
- Données personnelles limitées au nécessaire ; droit d'accès/rectification via
  le formulaire de contact.

## 10. Veille — vulnérabilité étudiée
**Injection SQL (OWASP A03:2021 – Injection).** Reste l'une des vulnérabilités
les plus critiques. Contre-mesure appliquée ici : requêtes préparées PDO
systématiques. Référence : OWASP Top 10 2021 —
<https://owasp.org/Top10/A03_2021-Injection/>.
