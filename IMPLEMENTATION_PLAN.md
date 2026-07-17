# Vite & Gourmand — Implementation Plan (Studi ECF: TP Développeur Web et Web Mobile)

**Purpose of this document:** A phased, build-ready plan for Claude Code to implement the complete
"Vite & Gourmand" catering ordering web application and produce every deliverable required by the
Studi in-training evaluation (ECF). Follow the phases in order. Each phase has objectives, tasks, a
Definition of Done (DoD), and the git workflow to apply.

> ⚠️ **Language note:** The *application UI and content* must be in **French** (it's a French
> certification for a French client). The *code, comments, commit messages, and internal docs* can be
> in English or French — pick one and stay consistent. The Part 1 project summary and the Part 3
> translation in the answer sheet must be in **French**.

---

## 0. Ground rules & conventions (read before starting)

### 0.1 Mandatory constraints from the brief
- **Two databases are required:** one **relational** (MySQL / MariaDB / PostgreSQL) AND one
  **non-relational / NoSQL** (MongoDB). The NoSQL store must back the **admin statistics/charts**
  (orders per menu, comparison chart) — this is explicitly required, not optional.
- **Public GitHub repository** (or repositories) — must be public so the jury can read the code.
- **Deployed, live, functional application** — penalties apply if it's not online at delivery.
- **Accessibility per RGAA** (Référentiel Général d'Amélioration de l'Accessibilité).
- **GDPR (RGPD) compliance** on all personal-data handling and forms.
- **Git best practices:** `main` + `develop` branches; one branch per feature off `develop`; merge to
  `develop` after test; merge `develop` → `main` when stable.

### 0.2 Reference technical stack (example from brief — allowed to substitute)
- **Front:** HTML5, CSS (Bootstrap 5), vanilla JS (fetch/AJAX for dynamic filtering).
- **Back-end:** PHP 8.x using **PDO** (prepared statements everywhere).
- **Relational DB:** MySQL 8 / MariaDB.
- **NoSQL DB:** MongoDB (via the `mongodb/mongodb` PHP library).
- **Deployment:** fly.io / Heroku / Azure / Vercel. Pick one that supports PHP + both DBs (or use
  managed DBs: e.g. PlanetScale/managed MySQL + MongoDB Atlas).

> If Claude Code prefers a framework (Symfony/Laravel), that's acceptable — but the brief warns that
> using fixtures/migrations "does not prove you master SQL," and it explicitly requires a hand-written
> **SQL file** for schema creation + data population. So even with a framework, ship a raw `.sql` file.

### 0.3 Definition of Done (applies to every feature)
A feature is "done" only when: it works on the deployed environment; inputs are validated server-side;
queries use prepared statements; it's keyboard-accessible and screen-reader-labelled (RGAA); it's
responsive (desktop + mobile); and it's covered by at least a manual test in the QA checklist.

### 0.4 Security baseline (apply from Phase 4 onward, verify in Phase 11)
- Passwords hashed with `password_hash()` (bcrypt/argon2); never stored or emailed in plaintext.
- All SQL via **PDO prepared statements** (no string concatenation).
- **CSRF tokens** on every state-changing form.
- Output escaping (`htmlspecialchars`) on all user-generated content to prevent XSS.
- Session hardening: `httponly`, `secure`, `samesite` cookies; session regeneration on login.
- Role-based access control checked **server-side** on every protected route.
- Rate-limit / throttle login and password-reset endpoints.
- HTTPS enforced on the deployed app.

---

## 1. Phase 1 — Analysis & Design (produces the "documentation" deliverables)

**Objective:** Turn the brief into concrete design artifacts before writing app code. Most non-code
deliverables come from this phase.

**Tasks**
1. **Needs analysis (Part 1 material):** write a ~200–250 word French project summary + functional
   specification (cahier des charges) covering all actors (visiteur, utilisateur, employé,
   administrateur) and features.
2. **Conceptual Data Model (MCD) / class diagram:** model these entities from Appendix 1 and the text:
   `utilisateur`, `role`, `commande`, `avis`, `menu`, `plat`, `allergene`, `regime`, `theme`,
   `horaire`, plus link tables for the relations (`menu`↔`plat`, `plat`↔`allergene`, `menu`↔`theme`,
   `menu`↔`regime`). Include order-status history for tracking.
3. **Use-case diagram** (per actor) and **sequence diagrams** for the critical flows: account creation,
   login/password reset, ordering a menu, employee status update (incl. material-return), admin stats.
4. **Wireframes & mockups (charte graphique deliverable):** produce **3 desktop + 3 mobile** mockups
   (home, menu overview with filters, order flow are good candidates). Define color palette + fonts.
5. **Technical reflection doc:** justify each tech choice (why PHP/PDO, why MySQL + MongoDB, why
   Bootstrap), with pros/cons — the brief weights this heavily.

**DoD / deliverables:** `docs/analyse-besoins.md`, `docs/mcd.png` (+ source), `docs/uml/` (use-case +
sequence), `docs/charte-graphique/` (palette, fonts, 6 mockups), `docs/reflexion-technique.md`.

**Git:** branch `feature/design-docs` → merge to `develop`.

---

## 2. Phase 2 — Environment, scaffolding & tooling

**Objective:** A running skeleton with both DB connections, routing, config, and the security baseline
stubbed in.

**Tasks**
1. Initialize repo, set up `main` + `develop`, add `.gitignore`, `.env.example`, LICENSE note.
2. Project structure, e.g.:
   ```
   /public        (web root: index.php front controller, assets)
   /src           (controllers, models, services)
   /config        (db config, routes)
   /database      (schema.sql, seed.sql)
   /docs          (all documentation deliverables)
   /tests         (manual test checklist + any automated tests)
   README.md
   ```
3. **Relational DB connection** via PDO (singleton/service), reading credentials from env.
4. **MongoDB connection** service (for stats), reading URI from env.
5. Front controller + simple router; base layout (header nav, footer) as reusable partials.
6. Config for mailer (SMTP) — used by welcome/confirmation/reset/notification emails.
7. Bootstrap 5 wired in; base CSS/theme from the charte graphique.

**DoD:** app boots locally; "hello" route renders through the layout; `/health` confirms both DB
connections succeed; mailer sends a test email.

**Git:** `feature/scaffold` → `develop`.

---

## 3. Phase 3 — Database layer (relational + NoSQL)

**Objective:** Ship the hand-written SQL schema and seed data (a required deliverable) and set up the
NoSQL collections.

**Tasks**
1. Write `database/schema.sql` — all tables from the MCD with keys, FKs, constraints:
   - `role`, `utilisateur` (with `role_id`, hashed `password`, GSM, email, postal address),
   - `menu` (title, min_people, price_per_person or price_for_min, description, `quantite_restante`/stock),
   - `plat`, `menu_plat` (link), `allergene`, `plat_allergene` (link),
   - `theme`, `menu_theme` (or FK), `regime`, `menu_regime` (or FK),
   - `commande` (dates, delivery time/place, prices, status, `pret_materiel`, `retour_materiel`),
   - `commande_statut_historique` (status + timestamp, for tracking),
   - `avis` (note 1–5, comment, status = validated/refused/pending),
   - `horaire` (jour, heure_ouverture, heure_fermeture), `contact_message`.
2. Write `database/seed.sql` — roles, an initial **admin** account (documented credentials for the
   jury), sample menus/dishes/allergens/themes/diets, opening hours, a couple of sample users/orders.
3. Set up **MongoDB** collections/service for order analytics (e.g. an `order_events` or
   `menu_stats` collection populated when orders change state) to feed the admin charts + revenue.
4. Decide the analytics sync strategy: write order events to Mongo at order create/status-change time.

**DoD:** `schema.sql` + `seed.sql` run cleanly from scratch; admin can log in with seeded creds; Mongo
receives an event when a test order is created.

**Git:** `feature/database` → `develop`.

---

## 4. Phase 4 — Authentication, authorization, GDPR

**Objective:** Secure account lifecycle for all roles.

**Tasks**
1. **Registration** (visitor → role "user"): fields name, first name, GSM, email, postal address,
   **password (≥10 chars, ≥1 special, ≥1 upper, ≥1 lower, ≥1 digit)** — validate client + server.
   Send an **automatic welcome email**. GDPR: consent checkbox + link to privacy policy.
2. **Login:** username = email + password; session; role-aware redirect.
3. **Password reset:** "forgot password" → email a time-limited reset link → reset form.
4. **RBAC:** middleware/guard checking role on every protected route (user/employee/admin areas).
5. **Admin-created employee accounts** are handled in Phase 9, but the auth primitives live here.
6. Apply the full **security baseline** (0.4): hashing, CSRF, session hardening, throttling.

**DoD:** all three roles can authenticate; wrong-role access is blocked server-side; reset flow works
end-to-end; password policy enforced; welcome email received.

**Git:** `feature/auth` → `develop`.

---

## 5. Phase 5 — Public front-end (home, nav, footer, menu overview, detail)

**Objective:** Everything a non-authenticated visitor sees, including dynamic filtering.

**Tasks**
1. **Home page:** company presentation, team professionalism section, **validated** customer reviews.
2. **Navigation:** home, all menus, login, contact (respect GDPR/security notes).
3. **Footer:** opening hours Monday–Sunday, links to **mentions légales** + **CGV**.
4. **Menu overview page:** card per menu (title, description, min people, price, "view detail" button);
   visible to auth + non-auth. Implement **filters**: max price, price range, theme, diet, min people —
   with **dynamic refresh via AJAX (no page reload)**.
5. **Detailed menu view:** show *all* menu data (gallery, dishes by course, allergens, theme, diet,
   conditions, stock). Prominently **highlight the menu conditions**. "Commander" button → order area
   (pre-fill the menu). If visitor is not authenticated, prompt login/registration first.

**DoD:** overview filters update results without reload; detail page shows every DB field; conditions
are visually prominent; order button routes correctly with auth gate.

**Git:** `feature/public-front` → `develop`.

---

## 6. Phase 6 — Ordering system & pricing engine

**Objective:** The full order flow with correct pricing rules.

**Tasks**
1. Order form: client name/email/first name + GSM **auto-filled** from account; delivery address, date,
   desired time, location; chosen menu **pre-positioned** if arriving from a menu's "commander" button.
2. **Number of people:** enforce the menu's minimum; update price live.
3. **Pricing engine:**
   - Base = price × people (respecting minimum).
   - **Delivery:** €5 flat + **€0.59 per km** travelled **if delivery is outside Bordeaux** (0 if in
     Bordeaux). Decide the distance source (geocoding API or a documented manual/estimated field).
   - **Discount:** **−10%** when the order has **≥5 more people than the menu minimum**.
   - Show an itemized price breakdown (menu price + delivery) **before validation**.
4. Persist order (status default e.g. "en attente"/"reçue"), decrement stock, write a Mongo event,
   send **order confirmation email**.

**DoD:** pricing matches every rule (Bordeaux vs outside, discount threshold); breakdown shown before
submit; confirmation email received; stock decremented; Mongo event written.

**Git:** `feature/ordering` → `develop`.

---

## 7. Phase 7 — User area

**Objective:** Self-service space for authenticated users.

**Tasks**
1. List the user's orders with full detail; edit personal information.
2. **Cancellation** allowed while the order is **not yet "accepté"**; **modification** allowed too, but
   **the menu choice is not editable**.
3. Once **"accepté"**, expose **order tracking** listing all statuses with date/time of each change.
4. On **"terminée"**, email the user inviting them to log in and leave a **review (note 1–5 + comment)**
   tied to that order.

**DoD:** cancel/modify rules enforced by status; menu choice locked; tracking shows status history with
timestamps; review submission works and lands in moderation queue (pending).

**Git:** `feature/user-area` → `develop`.

---

## 8. Phase 8 — Employee area

**Objective:** Operational back-office for staff.

**Tasks**
1. CRUD for **menus, dishes (plats), and opening hours**.
2. **Order management:** an employee **cannot modify/cancel an order without first contacting the
   client** — require a cancellation/contact reason specifying contact method (GSM/email) + motive.
3. **Order filter** by status and by specific client.
4. **Status workflow** with these states and their side effects:
   - `accepté` (validated by team) — after this, user can no longer cancel.
   - `en préparation` (kitchen).
   - `en cours de livraison` (logistics).
   - `livré`.
   - `en attente du retour de matériel` — if equipment was lent: **email the client** that failure to
     return within **10 business days** incurs a **€600 fee** (also stated in the CGV); client must
     contact the company to return it.
   - `terminée` — when delivered with no equipment loan, OR when lent equipment is returned.
5. **Review moderation:** validate reviews (→ shown on home page) or refuse them.

**DoD:** each status transition works and fires its side effects (esp. the material-return email);
contact-reason is enforced before cancel/modify; review validate/refuse reflects on the home page.

**Git:** `feature/employee-area` → `develop`.

---

## 9. Phase 9 — Admin area (incl. NoSQL analytics)

**Objective:** Administration + the required NoSQL-backed statistics.

**Tasks**
1. **Create employee accounts:** admin supplies email (=username) + password. Employee gets an email
   saying an account was created **but the password is NOT in the email** — they must contact the admin
   to get it. Implement exactly this behavior.
2. **Disable/deactivate** an employee account (e.g. on departure) — account becomes unusable.
3. **No admin-account creation from the app** (enforce this; admin is seeded/provisioned only).
4. Admin can do **everything an employee can**.
5. **Analytics (from MongoDB):** number of **orders per menu**, comparable across menus via a **chart**;
   plus a **revenue (chiffre d'affaires) per menu** calculation with **filters by menu and by time
   period**. Data must come from the **non-relational** store.

**DoD:** employee creation email omits the password; disabled accounts can't log in; admin cannot be
created via UI; charts render from Mongo data; revenue filters (menu + date range) return correct totals.

**Git:** `feature/admin-area` → `develop`.

---

## 10. Phase 10 — Contact + legal pages

**Objective:** Contact channel and mandatory legal content.

**Tasks**
1. **Contact form:** title, description, email → **sent by email to the company**; confirmation to user.
2. **Mentions légales** page and **CGV** page (CGV must mention the €600 equipment-return fee).

**DoD:** contact email delivered; legal pages linked from footer and reachable.

**Git:** `feature/contact-legal` → `develop`.

---

## 11. Phase 11 — Accessibility (RGAA), responsive, security hardening pass

**Objective:** Make the whole app compliant and robust.

**Tasks**
1. **RGAA pass:** semantic HTML, alt text, form labels, focus order, keyboard nav, color contrast,
   ARIA where needed; run an accessibility checker and fix issues.
2. **Responsive check** on all pages (desktop + mobile breakpoints match the mockups).
3. **Security audit** against the 0.4 baseline (SQLi, XSS, CSRF, auth bypass, session, rate limiting).
   Document the measures taken (needed for the "security dispositions" section of the copy).

**DoD:** documented accessibility check passes key criteria; no obvious OWASP-style holes; security
measures written up in `docs/securite.md`.

**Git:** `feature/a11y-security` → `develop`.

---

## 12. Phase 12 — Testing & QA

**Objective:** Verify every requirement via a traceability checklist (see Appendix A).

**Tasks**
1. Walk the **Requirements Traceability Matrix** (Appendix A) — every row must pass.
2. Test each **user journey** end-to-end for each role, including edge cases (min-people enforcement,
   discount threshold, Bordeaux vs outside delivery, material-return timer messaging).
3. Fix defects; re-run.

**DoD:** every matrix row = PASS; journeys documented with the credentials the jury will use.

**Git:** `feature/qa` → `develop`.

---

## 13. Phase 13 — Deployment

**Objective:** A live, functional public app (penalties if missing).

**Tasks**
1. Choose host (fly.io/Heroku/Azure/Vercel) supporting PHP + MySQL + MongoDB (managed DBs OK:
   e.g. MongoDB Atlas + managed MySQL).
2. Configure env vars/secrets (never commit them); run `schema.sql` + `seed.sql` on the prod DB.
3. Provision the **working admin account** the jury will use; verify it logs in on the live URL.
4. Enforce HTTPS; smoke-test all journeys on production.

**DoD:** public URL is live and functional; seeded admin works on prod; deployment steps documented.

**Git:** merge `develop` → `main`; tag a release.

---

## 14. Phase 14 — Documentation deliverables

Produce and commit all of these (several are explicitly required):

1. **`README.md`** — step-by-step to deploy the app **locally** (prereqs, env, DB import, run).
2. **`database/schema.sql` + `database/seed.sql`** — raw SQL (already built in Phase 3; confirm present).
3. **User manual (PDF)** — presents the app and provides **credentials** for every user journey.
4. **Charte graphique (PDF)** — color palette, fonts, and the **6 mockups** (3 desktop + 3 mobile).
5. **Project-management documentation** — how the project was managed (link to Jira/Notion/Trello +
   explanation).
6. **Technical documentation** — initial tech reflection, environment configuration, **MCD/class
   diagram**, **use-case + sequence diagrams**, and **deployment documentation** (approach + steps).
7. **`docs/securite.md`** — the security measures (from Phase 11) for the copy's security section.

**DoD:** all files committed to the public repo; PDFs generated and linked from README.

**Git:** `feature/docs-final` → `develop` → `main`.

---

## 15. Phase 15 — Submission preparation (do this last)

See the **Submission Requirements** section below and complete it.

---

# Submission Requirements (what to hand in, and how)

### A. Fill in the answer sheet ("Copie à rendre" — the `.doc`/`.docx`/Excel file)
The answer sheet header **must** contain (missing any = automatic rejection per the brief):
- **NOM** (last name), **Prénom** (first name), **Date de naissance**
- **Git link** (the PUBLIC repo)
- **Project-management tool link** (Jira / Notion / Trello)
- **Deployment link** (the live app URL)
- **Administrator login + password** (must actually work on the live deployment)

Then complete the four parts (in **French**):
- **Part 1 – Needs analysis:** ~200–250 word (≈20 lines) project summary; the cahier des charges /
  functional specifications. *(Reuse Phase 1 output.)*
- **Part 2 – Technical specifications:** technologies used + justification; how you set up your work
  environment (README.md); security mechanisms (forms, front-end, back-end); a technology-watch (veille)
  on a security vulnerability.
- **Part 3 – Research:** describe a work situation needing research from an **English-language** site
  (cite the source); quote the helpful excerpt **and translate it into French**.
- **Part 4 – Additional information:** other resources; any complementary info.

### B. Rename the answer-sheet file exactly:
```
ECF_TPDeveloppeurWebEtWebMobile_copiearendre_NOM_Prenom
```
(replace `NOM`/`Prenom` with your last/first name; keep the Word or Excel extension).

### C. Package the git deliverables (in the PUBLIC repo)
- `README.md` (local deployment procedure)
- Git history showing **best practices**: `main` + `develop`, feature branches, tested merges
- **SQL** files for DB creation + data population
- **User manual (PDF)** with credentials
- **Charte graphique (PDF)** with palette, font, and 6 mockups (3 desktop + 3 mobile)
- **Project-management documentation**
- **Technical documentation** (tech reflection, env config, MCD/class diagram, use-case + sequence
  diagrams, deployment doc)

### D. Upload & submit on the Studi platform
1. Check the required format and max size (the deposit accepts pdf, doc, docx, xls, xlsx, odt, rtf, txt,
   html; **20 MB max** per file).
2. If multiple files must go into one slot, **merge them into a single PDF**.
3. Open the file after upload to confirm it's the right file/version/format.
4. Click **"Déposer mon fichier"**, wait for upload to finish, then **"Soumettre mon évaluation"** →
   **"Valider"**. Uploading is not enough — you must **submit** to finalize.
5. Confirm the status shows **"Transmis pour correction"** in the top-right purple banner.
6. Keep a local copy of everything (a dedicated "Évaluations" folder).

### E. Final pre-submit checklist
- [ ] Live app URL works (incognito test) and admin login works on it.
- [ ] Public repo is actually public and contains all docs + SQL.
- [ ] Answer sheet header has all 5 required items (name/DOB, git, PM tool, deploy, admin creds).
- [ ] All 4 parts written in French.
- [ ] File renamed to the exact pattern.
- [ ] Combined into one PDF if needed; under 20 MB; opens correctly.
- [ ] Submitted (not just uploaded) and status = "Transmis pour correction".

---

## Appendix A — Requirements Traceability Matrix (QA gate for Phase 12)

| # | Requirement | Phase | Verified |
|---|-------------|-------|----------|
| 1 | Home: presentation + team + validated reviews | 5 | ☐ |
| 2 | Nav: home / all menus / login / contact | 5 | ☐ |
| 3 | Footer: hours Mon–Sun + mentions légales + CGV | 5,10 | ☐ |
| 4 | Menu has all attributes (theme, dishes, allergens, diet, conditions, stock, gallery) | 3,5 | ☐ |
| 5 | Overview visible to auth + non-auth | 5 | ☐ |
| 6 | Filters (max price / range / theme / diet / min people) refresh dynamically (AJAX) | 5 | ☐ |
| 7 | Detail view shows all DB fields + highlights conditions | 5 | ☐ |
| 8 | Registration fields + password policy (≥10, special/upper/lower/digit) | 4 | ☐ |
| 9 | Auto welcome email on registration | 4 | ☐ |
| 10 | Login (email) + password reset by email | 4 | ☐ |
| 11 | Order form auto-fills name/email/GSM; menu pre-positioned | 6 | ☐ |
| 12 | Delivery €5 + €0.59/km if outside Bordeaux | 6 | ☐ |
| 13 | Min-people enforced; −10% if ≥5 over minimum | 6 | ☐ |
| 14 | Price breakdown before validation; confirmation email | 6 | ☐ |
| 15 | User: view orders, edit info | 7 | ☐ |
| 16 | Cancel allowed until "accepté"; modify except menu choice | 7 | ☐ |
| 17 | Order tracking with status + timestamps after "accepté" | 7 | ☐ |
| 18 | On "terminée": email to leave review (1–5 + comment) | 7 | ☐ |
| 19 | Employee CRUD menus/dishes/hours | 8 | ☐ |
| 20 | No cancel/modify without contacting client (reason + method) | 8 | ☐ |
| 21 | Order filter by status / client | 8 | ☐ |
| 22 | All statuses incl. material-return €600/10-day email + terminée logic | 8 | ☐ |
| 23 | Employee validates/refuses reviews (→ home) | 8 | ☐ |
| 24 | Admin creates employee (password NOT emailed) | 9 | ☐ |
| 25 | Admin disables employee account | 9 | ☐ |
| 26 | Admin cannot be created from the app | 9 | ☐ |
| 27 | Admin does everything an employee can | 9 | ☐ |
| 28 | Orders-per-menu chart from **NoSQL** | 9 | ☐ |
| 29 | Revenue per menu with menu + date filters | 9 | ☐ |
| 30 | Contact form → email to company | 10 | ☐ |
| 31 | RGPD compliance on personal-data forms | 4,11 | ☐ |
| 32 | RGAA accessibility | 11 | ☐ |
| 33 | Deployed, live, functional (HTTPS) | 13 | ☐ |
| 34 | Public repo + all documentation deliverables | 14 | ☐ |

---

## Appendix B — Suggested branch/commit flow
```
main            ──────────────●(release tag)────────────●
                             /                          /
develop   ──●──●──●──●──●──●────●──●──●──●──●──●──●──●──
            \  \        /   \        /
             feature/  merge  feature/  merge ...
```
- One feature branch per phase task; PR/merge into `develop` after the task's DoD passes.
- Merge `develop` → `main` only at deployment-ready milestones (end of Phase 13, and final in Phase 14).
- Conventional commit style suggested: `feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`.
