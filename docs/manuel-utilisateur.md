# Manuel d'utilisation — Vite & Gourmand

Application de commande de traiteur événementiel.
**Application en ligne : <https://my-project.alwaysdata.net>**

> Ce document présente l'application et fournit les identifiants nécessaires à
> chaque parcours utilisateur (à exporter en PDF pour le dépôt).

## Comptes de démonstration

| Rôle | Identifiant (e-mail) | Mot de passe |
|------|----------------------|--------------|
| **Administrateur** | `admin@vite-gourmand.fr` | `Admin@2026!` |
| **Employé** | `employe@vite-gourmand.fr` | `Employe@2026!` |
| **Client** | `client@vite-gourmand.fr` | `Client@2026!` |

---

## 1. Visiteur (non connecté)
1. **Accueil** : présentation de l'entreprise, professionnalisme de l'équipe,
   avis clients validés.
2. **Nos menus** : liste des menus. Utilisez les **filtres** (prix, thème,
   régime, nombre de personnes) — la liste se met à jour **sans rechargement**.
3. **Détail d'un menu** : composition (entrées/plats/desserts), allergènes,
   thème, régime, **conditions** mises en avant, stock. Le bouton « Commander »
   invite à se connecter.

## 2. Client
1. **Inscription** (`/inscription`) : renseignez vos informations et un mot de
   passe conforme (≥ 10 caractères, majuscule, minuscule, chiffre, spécial).
   Acceptez la politique de confidentialité. Un e-mail de bienvenue est envoyé.
2. **Connexion** (`/connexion`) — mot de passe oublié possible par e-mail.
3. **Commander** : depuis un menu, cliquez « Commander ». Le formulaire est
   pré-rempli. Choisissez le nombre de personnes (≥ minimum), la date, l'heure et
   l'adresse. Le **récapitulatif de prix** (menu, remise éventuelle, livraison)
   s'affiche en direct. Validez : e-mail de confirmation.
4. **Mon compte → Mes commandes** : suivez vos commandes.
   - **Annulation / modification** possibles tant que la commande n'est pas
     « acceptée » (le menu n'est pas modifiable).
   - Après « acceptée » : **suivi** des statuts horodatés.
   - Après « terminée » : laissez un **avis** (note + commentaire).
5. **Mes informations** : modifiez vos coordonnées.

## 3. Employé
Accès via **Espace employé** après connexion.
1. **Commandes** : liste filtrable par **statut** et par **client**.
2. **Détail commande** : faites évoluer le statut
   (acceptée → en préparation → en cours de livraison → livrée →
   [attente retour matériel] → terminée). Cochez « Matériel prêté » si besoin :
   le passage en « attente du retour de matériel » envoie un e-mail au client
   (frais de 600 € au-delà de 10 jours ouvrés).
3. **Annulation** : impossible sans indiquer la **méthode de contact** et le
   **motif** (le client doit avoir été contacté).
4. **Avis** : validez (publication sur l'accueil) ou refusez les avis.
5. **Menus / Plats / Horaires** : création, modification, suppression.

## 4. Administrateur
Accès via **Administration**. L'administrateur peut tout faire comme un employé,
plus :
1. **Tableau de bord (statistiques NoSQL)** : graphique du **nombre de commandes
   par menu** et **chiffre d'affaires par menu**, filtrable par menu et par
   période.
2. **Employés** : créer un compte employé (l'employé reçoit un e-mail **sans le
   mot de passe** — à lui communiquer). Désactiver / réactiver un compte.

---

## Notes
- Toutes les pages sont responsives (ordinateur et mobile) et conçues selon les
  critères d'accessibilité RGAA.
- En environnement de démonstration, les e-mails peuvent être écrits sur disque
  (`storage/mail`) selon la configuration.
