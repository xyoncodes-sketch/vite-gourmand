# Charte graphique — Vite & Gourmand

Identité visuelle de l'application. Les valeurs ci-dessous correspondent au code
réel (`public/assets/css/style.css`, variables CSS `:root`) et à Bootstrap 5.

## 1. Palette de couleurs

| Rôle | Couleur | Hex | Usage |
|------|---------|-----|-------|
| Primaire — « brun gourmand » | ![#6b3f2b](https://placehold.co/15x15/6b3f2b/6b3f2b.png) | `#6B3F2B` | Titres de marque, dégradés, accents chauds |
| Secondaire — « doré » | ![#e0a458](https://placehold.co/15x15/e0a458/e0a458.png) | `#E0A458` | Boutons d'action (CTA), survols, focus |
| Doré foncé (survol) | ![#cf9345](https://placehold.co/15x15/cf9345/cf9345.png) | `#CF9345` | État `:hover` des boutons dorés |
| Sombre / texte | ![#212529](https://placehold.co/15x15/212529/212529.png) | `#212529` | Barre de navigation, pied de page |
| Texte courant | ![#2b2b2b](https://placehold.co/15x15/2b2b2b/2b2b2b.png) | `#2B2B2B` | Corps de texte |
| Fond clair | ![#f8f9fa](https://placehold.co/15x15/f8f9fa/f8f9fa.png) | `#F8F9FA` | Sections alternées (Bootstrap `bg-light`) |

Couleurs sémantiques (Bootstrap) pour les statuts et alertes : succès (vert),
danger (rouge), info (bleu), avertissement (doré).

```css
:root {
    --vg-primary: #6b3f2b;  /* brun gourmand */
    --vg-accent:  #e0a458;  /* doré */
    --vg-dark:    #212529;
}
```

## 2. Typographie

| Usage | Police | Repli |
|-------|--------|-------|
| Titres (`h1`–`h3`), marque | **Georgia** (serif) | "Times New Roman", serif |
| Corps de texte, formulaires | **Segoe UI** | system-ui, -apple-system, sans-serif |

- Hiérarchie assurée par les classes Bootstrap (`display-4`, `h3`, `lead`, `small`).
- Le serif sur les titres évoque le raffinement gastronomique ; le sans-serif
  garantit la lisibilité des contenus et formulaires.

## 3. Composants

- **Boutons** : action principale en doré (`.btn-warning`), actions secondaires
  en contour (`.btn-outline-*`). Coins arrondis Bootstrap.
- **Cartes** (`.card`) : menus, tableaux de bord, blocs d'information — ombre
  légère (`shadow-sm`).
- **Vignettes de menu** (`.menu-thumb`) : dégradé brun → doré à 135°, titre centré
  (visuels de substitution, remplaçables par de vraies photos).
- **Badges** : statuts de commande et modération (couleurs sémantiques).
- **Barre de navigation** : sombre, fixée en haut ; **pied de page** : sombre,
  horaires + liens légaux.
- **Héros d'accueil** : image plein écran assombrie + titre et CTA centrés.

## 4. Accessibilité (RGAA)

- **Focus visible** : contour doré de 3 px sur liens, boutons et champs
  (`:focus-visible`).
- **Contrastes** : texte sombre sur fond clair ; texte blanc sur barres sombres
  et sur le dégradé brun/doré — ratios conformes AA.
- Structure sémantique (`header`, `nav`, `main`, `footer`), libellés de
  formulaire associés, `aria-label` sur les visuels décoratifs, lien d'évitement
  « Aller au contenu principal ».

## 5. Maquettes (3 desktop + 3 mobile)

Les écrans de référence de la charte sont :

| # | Écran | URL |
|---|-------|-----|
| 1 | Accueil | `/` |
| 2 | Liste des menus + filtres | `/menus` |
| 3 | Détail d'un menu / commande | `/menus/3` puis `/commander?menu=3` |

Chacun est décliné en **version bureau** et **version mobile** (responsive
Bootstrap, points de rupture `md`/`lg`), capturé depuis l'application en ligne
<https://my-project.alwaysdata.net>.

| Écran | Bureau | Mobile |
|-------|--------|--------|
| Accueil | ![Accueil bureau](charte-graphique/accueil-desktop.png) | ![Accueil mobile](charte-graphique/accueil-mobile.png) |
| Menus | ![Menus bureau](charte-graphique/menus-desktop.png) | ![Menus mobile](charte-graphique/menus-mobile.png) |
| Détail | ![Détail bureau](charte-graphique/detail-desktop.png) | ![Détail mobile](charte-graphique/detail-mobile.png) |

### Gabarit (wireframe) — Accueil
```
┌───────────────────────────────────────────────┐
│  NAV : Marque | Menus | Contact | Connexion    │
├───────────────────────────────────────────────┤
│      HÉROS : titre + slogan + [Découvrir]      │
├───────────────────────────────────────────────┤
│   3 arguments (équipe | produits | livraison)  │
├───────────────────────────────────────────────┤
│           Avis clients (cartes)                │
├───────────────────────────────────────────────┤
│  PIED : horaires | mentions | CGV | contact    │
└───────────────────────────────────────────────┘
```

### Gabarit — Liste des menus
```
┌───────────────┬───────────────────────────────┐
│  FILTRES      │  Cartes menus (grille)         │
│  prix min/max │  [img] Titre                   │
│  personnes    │  prix • min • thème • régime   │
│  thème        │  [Voir le détail]              │
│  régime       │  … mise à jour AJAX …          │
└───────────────┴───────────────────────────────┘
```

### Gabarit — Commande
```
┌───────────────────────────────────────────────┐
│  Coordonnées (pré-remplies)                    │
│  Nb personnes | Date | Heure                   │
│  Adresse | CP | Ville | Distance (hors Bx)     │
│  ┌─ Récapitulatif ───────────────┐             │
│  │ Menu … | Remise … | Livraison │  (live)     │
│  │ TOTAL …                        │            │
│  └───────────────────────────────┘             │
│  [Valider la commande]                         │
└───────────────────────────────────────────────┘
```
