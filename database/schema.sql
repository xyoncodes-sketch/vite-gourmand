-- =============================================================================
--  Vite & Gourmand — Schéma de la base de données relationnelle
--  SGBD cible : MySQL 8 / MariaDB 10.4+
--  Encodage   : utf8mb4 (support complet des caractères et emojis)
--
--  Ce fichier est écrit à la main (aucune migration/ORM) afin de démontrer
--  la maîtrise du SQL, comme exigé par le sujet de l'ECF.
--  Exécution : mysql -u root -p < database/schema.sql
-- =============================================================================

DROP DATABASE IF EXISTS vite_gourmand;
CREATE DATABASE vite_gourmand
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE vite_gourmand;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------------------------
-- Table : role
-- Rôles applicatifs (le « visiteur » n'est pas un rôle : c'est un utilisateur
-- non authentifié).
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS role;
CREATE TABLE role (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom  VARCHAR(50)  NOT NULL,
    CONSTRAINT pk_role PRIMARY KEY (id),
    CONSTRAINT uq_role_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : utilisateur
-- Comptes clients, employés et administrateur.
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS utilisateur;
CREATE TABLE utilisateur (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    role_id           INT UNSIGNED NOT NULL,
    nom               VARCHAR(100) NOT NULL,
    prenom            VARCHAR(100) NOT NULL,
    email             VARCHAR(180) NOT NULL,
    mot_de_passe      VARCHAR(255) NOT NULL,          -- hash password_hash() (bcrypt/argon2)
    gsm               VARCHAR(20)  NOT NULL,
    adresse_postale   VARCHAR(255) DEFAULT NULL,
    code_postal       VARCHAR(10)  DEFAULT NULL,
    ville             VARCHAR(100) DEFAULT NULL,
    actif             TINYINT(1)   NOT NULL DEFAULT 1, -- 0 = compte désactivé (départ employé)
    consentement_rgpd TINYINT(1)   NOT NULL DEFAULT 0,
    reset_token       VARCHAR(255) DEFAULT NULL,       -- réinitialisation de mot de passe
    reset_expires_at  DATETIME     DEFAULT NULL,
    date_creation     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_utilisateur PRIMARY KEY (id),
    CONSTRAINT uq_utilisateur_email UNIQUE (email),
    CONSTRAINT fk_utilisateur_role FOREIGN KEY (role_id)
        REFERENCES role (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Référentiels : theme, regime, allergene
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS theme;
CREATE TABLE theme (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(80)  NOT NULL,
    CONSTRAINT pk_theme PRIMARY KEY (id),
    CONSTRAINT uq_theme_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS regime;
CREATE TABLE regime (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(80)  NOT NULL,              -- ex : végétarien, sans gluten, halal
    CONSTRAINT pk_regime PRIMARY KEY (id),
    CONSTRAINT uq_regime_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS allergene;
CREATE TABLE allergene (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(80)  NOT NULL,              -- ex : gluten, arachides, lactose
    CONSTRAINT pk_allergene PRIMARY KEY (id),
    CONSTRAINT uq_allergene_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : menu
-- prix_par_personne : tarif unitaire ; nb_personnes_min : minimum requis.
-- quantite_restante : stock disponible (décrémenté à la commande).
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS menu;
CREATE TABLE menu (
    id                INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    titre             VARCHAR(150)   NOT NULL,
    description       TEXT           NOT NULL,
    nb_personnes_min  INT UNSIGNED   NOT NULL DEFAULT 1,
    prix_par_personne DECIMAL(8,2)   NOT NULL,
    conditions        TEXT           DEFAULT NULL,     -- conditions du menu (mises en avant côté détail)
    quantite_restante INT UNSIGNED   NOT NULL DEFAULT 0,
    image             VARCHAR(255)   DEFAULT NULL,
    actif             TINYINT(1)     NOT NULL DEFAULT 1,
    date_creation     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_menu PRIMARY KEY (id),
    CONSTRAINT ck_menu_prix CHECK (prix_par_personne >= 0),
    CONSTRAINT ck_menu_min  CHECK (nb_personnes_min >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : plat
-- categorie : entrée / plat / dessert / boisson (position dans le menu).
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS plat;
CREATE TABLE plat (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom         VARCHAR(150) NOT NULL,
    description TEXT         DEFAULT NULL,
    categorie   ENUM('entree','plat','dessert','boisson') NOT NULL DEFAULT 'plat',
    image       VARCHAR(255) DEFAULT NULL,
    CONSTRAINT pk_plat PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table galerie : plusieurs images par menu.
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS menu_image;
CREATE TABLE menu_image (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_id INT UNSIGNED NOT NULL,
    chemin  VARCHAR(255) NOT NULL,
    alt     VARCHAR(180) DEFAULT NULL,       -- texte alternatif (accessibilité RGAA)
    CONSTRAINT pk_menu_image PRIMARY KEY (id),
    CONSTRAINT fk_menu_image_menu FOREIGN KEY (menu_id)
        REFERENCES menu (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- Tables de liaison (relations n..n)
-- =============================================================================

-- menu <-> plat
DROP TABLE IF EXISTS menu_plat;
CREATE TABLE menu_plat (
    menu_id INT UNSIGNED NOT NULL,
    plat_id INT UNSIGNED NOT NULL,
    CONSTRAINT pk_menu_plat PRIMARY KEY (menu_id, plat_id),
    CONSTRAINT fk_menu_plat_menu FOREIGN KEY (menu_id)
        REFERENCES menu (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_menu_plat_plat FOREIGN KEY (plat_id)
        REFERENCES plat (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- plat <-> allergene
DROP TABLE IF EXISTS plat_allergene;
CREATE TABLE plat_allergene (
    plat_id      INT UNSIGNED NOT NULL,
    allergene_id INT UNSIGNED NOT NULL,
    CONSTRAINT pk_plat_allergene PRIMARY KEY (plat_id, allergene_id),
    CONSTRAINT fk_plat_allergene_plat FOREIGN KEY (plat_id)
        REFERENCES plat (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_plat_allergene_allergene FOREIGN KEY (allergene_id)
        REFERENCES allergene (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- menu <-> theme
DROP TABLE IF EXISTS menu_theme;
CREATE TABLE menu_theme (
    menu_id  INT UNSIGNED NOT NULL,
    theme_id INT UNSIGNED NOT NULL,
    CONSTRAINT pk_menu_theme PRIMARY KEY (menu_id, theme_id),
    CONSTRAINT fk_menu_theme_menu FOREIGN KEY (menu_id)
        REFERENCES menu (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_menu_theme_theme FOREIGN KEY (theme_id)
        REFERENCES theme (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- menu <-> regime
DROP TABLE IF EXISTS menu_regime;
CREATE TABLE menu_regime (
    menu_id   INT UNSIGNED NOT NULL,
    regime_id INT UNSIGNED NOT NULL,
    CONSTRAINT pk_menu_regime PRIMARY KEY (menu_id, regime_id),
    CONSTRAINT fk_menu_regime_menu FOREIGN KEY (menu_id)
        REFERENCES menu (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_menu_regime_regime FOREIGN KEY (regime_id)
        REFERENCES regime (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- Commandes
-- =============================================================================

-- -----------------------------------------------------------------------------
-- Table : commande
-- Le menu choisi n'est pas modifiable après création (règle métier Phase 7).
-- Détail du prix conservé pour la facture et la traçabilité.
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS commande;
CREATE TABLE commande (
    id                    INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    utilisateur_id        INT UNSIGNED   NOT NULL,
    menu_id               INT UNSIGNED   NOT NULL,
    nb_personnes          INT UNSIGNED   NOT NULL,
    -- Livraison
    adresse_livraison     VARCHAR(255)   NOT NULL,
    code_postal_livraison VARCHAR(10)    NOT NULL,
    ville_livraison       VARCHAR(100)   NOT NULL,
    date_livraison        DATE           NOT NULL,
    heure_livraison       TIME           NOT NULL,
    distance_km           DECIMAL(6,2)   NOT NULL DEFAULT 0,   -- 0 si Bordeaux
    -- Tarification (détaillée avant validation)
    prix_menu             DECIMAL(10,2)  NOT NULL,             -- prix_par_personne * nb_personnes
    prix_livraison        DECIMAL(10,2)  NOT NULL DEFAULT 0,   -- 5€ + 0,59€/km hors Bordeaux
    remise                DECIMAL(10,2)  NOT NULL DEFAULT 0,   -- -10% si >= 5 personnes au-dessus du minimum
    prix_total            DECIMAL(10,2)  NOT NULL,
    -- Statut & matériel
    statut ENUM(
        'en_attente',
        'accepte',
        'en_preparation',
        'en_cours_livraison',
        'livre',
        'attente_retour_materiel',
        'terminee',
        'annulee'
    ) NOT NULL DEFAULT 'en_attente',
    pret_materiel         TINYINT(1)     NOT NULL DEFAULT 0,   -- du matériel a-t-il été prêté ?
    retour_materiel       TINYINT(1)     NOT NULL DEFAULT 0,   -- le matériel a-t-il été rendu ?
    -- Contact obligatoire avant annulation/modification par un employé
    contact_motif         VARCHAR(255)   DEFAULT NULL,
    contact_methode       ENUM('gsm','email') DEFAULT NULL,
    date_creation         DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_commande PRIMARY KEY (id),
    CONSTRAINT fk_commande_utilisateur FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateur (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_commande_menu FOREIGN KEY (menu_id)
        REFERENCES menu (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT ck_commande_nb CHECK (nb_personnes >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : commande_statut_historique
-- Historise chaque changement de statut (suivi de commande daté).
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS commande_statut_historique;
CREATE TABLE commande_statut_historique (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    commande_id   INT UNSIGNED NOT NULL,
    statut        ENUM(
        'en_attente','accepte','en_preparation','en_cours_livraison',
        'livre','attente_retour_materiel','terminee','annulee'
    ) NOT NULL,
    modifie_par   INT UNSIGNED DEFAULT NULL,          -- utilisateur ayant fait le changement
    commentaire   VARCHAR(255) DEFAULT NULL,
    date_changement DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_statut_hist PRIMARY KEY (id),
    CONSTRAINT fk_statut_hist_commande FOREIGN KEY (commande_id)
        REFERENCES commande (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_statut_hist_user FOREIGN KEY (modifie_par)
        REFERENCES utilisateur (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : avis
-- Note 1..5 + commentaire ; modération (en_attente / valide / refuse).
-- Rattaché à une commande terminée.
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS avis;
CREATE TABLE avis (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilisateur_id INT UNSIGNED NOT NULL,
    commande_id    INT UNSIGNED NOT NULL,
    note           TINYINT UNSIGNED NOT NULL,
    commentaire    TEXT         DEFAULT NULL,
    statut         ENUM('en_attente','valide','refuse') NOT NULL DEFAULT 'en_attente',
    date_creation  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_avis PRIMARY KEY (id),
    CONSTRAINT uq_avis_commande UNIQUE (commande_id),    -- un avis par commande
    CONSTRAINT fk_avis_utilisateur FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateur (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_avis_commande FOREIGN KEY (commande_id)
        REFERENCES commande (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT ck_avis_note CHECK (note BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : horaire (horaires d'ouverture, lundi -> dimanche)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS horaire;
CREATE TABLE horaire (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jour             ENUM('lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche') NOT NULL,
    heure_ouverture  TIME         DEFAULT NULL,
    heure_fermeture  TIME         DEFAULT NULL,
    ferme            TINYINT(1)   NOT NULL DEFAULT 0,     -- 1 = fermé ce jour-là
    CONSTRAINT pk_horaire PRIMARY KEY (id),
    CONSTRAINT uq_horaire_jour UNIQUE (jour)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table : contact_message (formulaire de contact)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS contact_message;
CREATE TABLE contact_message (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titre         VARCHAR(150) NOT NULL,
    email         VARCHAR(180) NOT NULL,
    description   TEXT         NOT NULL,
    traite        TINYINT(1)   NOT NULL DEFAULT 0,
    date_creation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_contact_message PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Index utiles pour les filtres et le back-office.
CREATE INDEX idx_commande_statut       ON commande (statut);
CREATE INDEX idx_commande_utilisateur  ON commande (utilisateur_id);
CREATE INDEX idx_menu_prix             ON menu (prix_par_personne);
CREATE INDEX idx_avis_statut           ON avis (statut);
