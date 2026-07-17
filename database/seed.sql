-- =============================================================================
--  Vite & Gourmand — Données d'amorçage (seed)
--  À exécuter APRÈS schema.sql :
--      mysql -u root -p vite_gourmand < database/seed.sql
--
--  Comptes de démonstration (documentés pour le jury) :
--    Administrateur : admin@vite-gourmand.fr   / Admin@2026!
--    Employé        : employe@vite-gourmand.fr / Employe@2026!
--    Client         : client@vite-gourmand.fr  / Client@2026!
--  (mots de passe hachés avec password_hash() / bcrypt)
-- =============================================================================

USE vite_gourmand;
SET NAMES utf8mb4;

-- --- Rôles -------------------------------------------------------------------
INSERT INTO role (id, nom) VALUES
    (1, 'utilisateur'),
    (2, 'employe'),
    (3, 'administrateur');

-- --- Utilisateurs ------------------------------------------------------------
-- Les hash correspondent aux mots de passe documentés ci-dessus.
INSERT INTO utilisateur
    (id, role_id, nom, prenom, email, mot_de_passe, gsm, adresse_postale, code_postal, ville, actif, consentement_rgpd)
VALUES
    (1, 3, 'Admin', 'Principal', 'admin@vite-gourmand.fr',
     '$2y$10$6JGipbdiP1tEDShbnLs/9OUV/SBTcrxIVOLizWp3ZedWxixSFbcq.',
     '0600000001', '12 Quai des Chartrons', '33000', 'Bordeaux', 1, 1),
    (2, 2, 'Durand', 'Sophie', 'employe@vite-gourmand.fr',
     '$2y$10$LKdT/7xiakTN2R5CqqbN/eGHixjkNZriGlKRvtL6NKTTOVpSSY3cu',
     '0600000002', '5 Rue Sainte-Catherine', '33000', 'Bordeaux', 1, 1),
    (3, 1, 'Martin', 'Julien', 'client@vite-gourmand.fr',
     '$2y$10$uY6lF5WgUoRAxlqbObQpkO1xGuhF4ySSuKXhh8L4xrEN9Un7wz3Re',
     '0600000003', '8 Avenue Thiers', '33100', 'Bordeaux', 1, 1);

-- --- Thèmes ------------------------------------------------------------------
INSERT INTO theme (id, nom) VALUES
    (1, 'Mariage'),
    (2, 'Anniversaire'),
    (3, 'Séminaire d''entreprise'),
    (4, 'Cocktail'),
    (5, 'Buffet campagnard');

-- --- Régimes -----------------------------------------------------------------
INSERT INTO regime (id, nom) VALUES
    (1, 'Standard'),
    (2, 'Végétarien'),
    (3, 'Végan'),
    (4, 'Sans gluten'),
    (5, 'Halal');

-- --- Allergènes --------------------------------------------------------------
INSERT INTO allergene (id, nom) VALUES
    (1, 'Gluten'),
    (2, 'Lactose'),
    (3, 'Œufs'),
    (4, 'Arachides'),
    (5, 'Fruits à coque'),
    (6, 'Crustacés'),
    (7, 'Soja');

-- --- Plats -------------------------------------------------------------------
INSERT INTO plat (id, nom, description, categorie) VALUES
    (1,  'Velouté de potiron',            'Velouté onctueux au potiron et crème fraîche.', 'entree'),
    (2,  'Salade landaise',               'Gésiers, magret fumé, tomates et croûtons.',    'entree'),
    (3,  'Tartare de saumon',             'Saumon frais, aneth et agrumes.',               'entree'),
    (4,  'Magret de canard',              'Magret rôti, sauce au miel et pommes grenailles.', 'plat'),
    (5,  'Filet de bar',                  'Bar rôti, écrasé de pommes de terre.',          'plat'),
    (6,  'Risotto aux champignons',       'Risotto crémeux aux cèpes (végétarien).',       'plat'),
    (7,  'Curry de légumes',              'Curry de légumes de saison et riz basmati (végan).', 'plat'),
    (8,  'Fondant au chocolat',           'Cœur coulant, chocolat noir de couverture.',    'dessert'),
    (9,  'Tarte aux fruits',              'Pâte sablée, crème pâtissière et fruits frais.','dessert'),
    (10, 'Assortiment de macarons',       'Six macarons parfums assortis.',               'dessert'),
    (11, 'Jus de fruits pressés',         'Sélection de jus de fruits frais.',            'boisson'),
    (12, 'Eau minérale',                  'Eau plate et pétillante.',                     'boisson');

-- --- Allergènes des plats ----------------------------------------------------
INSERT INTO plat_allergene (plat_id, allergene_id) VALUES
    (1, 2),                 -- velouté : lactose
    (2, 1), (2, 3),         -- salade : gluten, œufs
    (3, 6),                 -- tartare : crustacés (traces)
    (4, 1),                 -- magret : gluten (sauce)
    (5, 2),                 -- bar : lactose
    (6, 2),                 -- risotto : lactose
    (8, 1), (8, 2), (8, 3), -- fondant : gluten, lactose, œufs
    (9, 1), (9, 2), (9, 3), -- tarte : gluten, lactose, œufs
    (10, 3), (10, 5);       -- macarons : œufs, fruits à coque

-- --- Menus --------------------------------------------------------------------
INSERT INTO menu
    (id, titre, description, nb_personnes_min, prix_par_personne, conditions, quantite_restante, image, actif)
VALUES
    (1, 'Menu Prestige Mariage',
     'Un menu raffiné en trois services, pensé pour les grands événements.',
     20, 45.00,
     'Réservation minimum 15 jours à l''avance. Matériel (vaisselle, mobilier) prêté sur demande, à restituer sous 10 jours ouvrés.',
     100, 'menu-mariage.jpg', 1),
    (2, 'Menu Cocktail Dînatoire',
     'Assortiment de pièces salées et sucrées à partager, format buffet debout.',
     10, 28.00,
     'Commande jusqu''à 72h avant l''événement. Livraison offerte sur Bordeaux intra-muros.',
     150, 'menu-cocktail.jpg', 1),
    (3, 'Menu Séminaire',
     'Formule déjeuner d''affaires : entrée, plat, dessert, boissons incluses.',
     8, 22.50,
     'Idéal pour réunions et séminaires. Facturation sur devis possible pour les entreprises.',
     200, 'menu-seminaire.jpg', 1),
    (4, 'Menu Végétarien Gourmand',
     'Une sélection 100% végétarienne, créative et de saison.',
     6, 24.00,
     'Menu adaptable en version végan sur demande.',
     80, 'menu-vege.jpg', 1);

-- --- Composition des menus (menu_plat) ---------------------------------------
INSERT INTO menu_plat (menu_id, plat_id) VALUES
    (1, 3), (1, 4), (1, 8), (1, 11),     -- Prestige : tartare, magret, fondant, jus
    (2, 2), (2, 10), (2, 11), (2, 12),   -- Cocktail : salade, macarons, jus, eau
    (3, 1), (3, 5), (3, 9), (3, 12),     -- Séminaire : velouté, bar, tarte, eau
    (4, 1), (4, 6), (4, 7), (4, 9);      -- Végétarien : velouté, risotto, curry, tarte

-- --- Thèmes des menus (menu_theme) -------------------------------------------
INSERT INTO menu_theme (menu_id, theme_id) VALUES
    (1, 1), (1, 4),
    (2, 4), (2, 2),
    (3, 3),
    (4, 2), (4, 5);

-- --- Régimes des menus (menu_regime) -----------------------------------------
INSERT INTO menu_regime (menu_id, regime_id) VALUES
    (1, 1),
    (2, 1),
    (3, 1),
    (4, 2), (4, 3), (4, 4);

-- --- Galerie d'images --------------------------------------------------------
INSERT INTO menu_image (menu_id, chemin, alt) VALUES
    (1, 'menu-mariage-1.jpg', 'Table dressée pour un mariage'),
    (1, 'menu-mariage-2.jpg', 'Assiette de magret de canard'),
    (2, 'menu-cocktail-1.jpg', 'Pièces de cocktail dînatoire'),
    (3, 'menu-seminaire-1.jpg', 'Plateau repas séminaire'),
    (4, 'menu-vege-1.jpg', 'Assiette végétarienne colorée');

-- --- Horaires d'ouverture ----------------------------------------------------
INSERT INTO horaire (jour, heure_ouverture, heure_fermeture, ferme) VALUES
    ('lundi',    '09:00:00', '19:00:00', 0),
    ('mardi',    '09:00:00', '19:00:00', 0),
    ('mercredi', '09:00:00', '19:00:00', 0),
    ('jeudi',    '09:00:00', '19:00:00', 0),
    ('vendredi', '09:00:00', '19:00:00', 0),
    ('samedi',   '09:00:00', '18:00:00', 0),
    ('dimanche', '10:00:00', '15:00:00', 0);

-- --- Commande de démonstration -----------------------------------------------
-- Client Julien Martin, menu Séminaire, 10 personnes, livraison Bordeaux (0 km).
-- prix_menu = 22.50 * 10 = 225 ; livraison Bordeaux = 0 ;
-- remise : 10 personnes vs minimum 8 -> écart de 2 (< 5) -> pas de remise.
INSERT INTO commande
    (id, utilisateur_id, menu_id, nb_personnes, adresse_livraison, code_postal_livraison,
     ville_livraison, date_livraison, heure_livraison, distance_km,
     prix_menu, prix_livraison, remise, prix_total, statut, pret_materiel, retour_materiel)
VALUES
    (1, 3, 3, 10, '8 Avenue Thiers', '33100', 'Bordeaux',
     '2026-08-15', '12:00:00', 0,
     225.00, 0.00, 0.00, 225.00, 'terminee', 0, 0);

INSERT INTO commande_statut_historique (commande_id, statut, modifie_par, commentaire) VALUES
    (1, 'en_attente', 3, 'Commande créée par le client'),
    (1, 'accepte', 2, 'Validée par l''équipe'),
    (1, 'en_preparation', 2, 'En cuisine'),
    (1, 'en_cours_livraison', 2, 'Départ livraison'),
    (1, 'livre', 2, 'Livrée au client'),
    (1, 'terminee', 2, 'Aucun matériel prêté — clôturée');

-- --- Avis validé (affiché en page d'accueil) ---------------------------------
INSERT INTO avis (id, utilisateur_id, commande_id, note, commentaire, statut) VALUES
    (1, 3, 1, 5, 'Prestation impeccable pour notre séminaire, produits frais et livraison à l''heure. Je recommande !', 'valide');
