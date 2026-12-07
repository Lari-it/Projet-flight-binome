# AGENT_TODO : application de location de voitures (PHP Flight + SQLite)

> **Ce fichier est destiné à un agent de code (Claude Code, Copilot agent, etc.).**
> Lis-le en entier avant d'écrire la moindre ligne. Il contient le contexte, les règles, les décisions déjà prises et la liste des tâches, tour par tour.

---

## 0. Message à donner à l'agent au démarrage

```
Lis AGENT_TODO.md en entier, puis exécute le TOUR demandé (ex : "Tour 1").
Respecte strictement le workflow Git de la section 3.
À la fin du tour : fais la checklist de sortie, mets à jour HANDOFF.md,
affiche le résumé de passage de relais, puis ARRÊTE-TOI et attends ma consigne.
Ne commence jamais le tour suivant sans que je te le demande.
```

---

## 1. Contexte du projet

- **Sujet** : application web de gestion d'une agence de **location de voitures** (clients, véhicules, agences, contrats de location).
- **Cadre** : devoir ITUniversity en **binôme** (membre **A** et membre **B**), un seul PC, collaboration via **Git**.
- **Stack imposée** : **PHP 8.1+**, micro-framework **Flight** (`flightphp/core`), base **SQLite** via **PDO**. Pas d'autre framework PHP. Front : HTML/CSS/JS simples (pas de build npm obligatoire).
- **Public visé** : les correcteurs vont tester : s'inscrire, créer un client et un contrat, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord.

### Principe du travail séquentiel (Pas de zigzag : A termine tout le Back, puis B fait tout le Front)

Le **Membre A** réalise l'intégralité du **Backend** en 4 étapes (Tours 1 à 4). Il produit des **vues HTML brutes minimales** (sans CSS) pour que chaque route et chaque logique métier soit 100 % fonctionnelle et testable.
Une fois que **A a terminé et validé les Tours 1 à 4**, il passe le relais au **Membre B** qui réalise l'intégralité du **Frontend, Design, Graphiques, Documentation et Recette** en 4 étapes (Tours 5 à 8), **sans casser la logique serveur de A**.

| Tour | Membre | Pôle | Thème |
|---|---|---|---|
| **1** | **A** | 🔧 BACKEND | Installation, base de données, authentification, autorisation |
| **2** | **A** | 🔧 BACKEND | Backend clients + catalogue (catégories, agences, véhicules) + listes avancées |
| **3** | **A** | 🔧 BACKEND | Contrats de location, fiches détail, indicateurs du dashboard, profil & admin |
| **4** | **A** | 🔧 BACKEND | Niveau avancé (suppression logique, corbeille, journal, mdp oublié) + audit sécurité |
| **5** | **B** | 🎨 FRONT & DOCS | Design system, maquettes, layout global, navigation par rôle, pages d'erreur & auth |
| **6** | **B** | 🎨 FRONT & DOCS | Vues clients et catalogue (listes, tri, recherche, filtres, pagination, détails) |
| **7** | **B** | 🎨 FRONT & DOCS | Vues contrats, dashboard + graphique, profil, admin & retours utilisateur |
| **8** | **B** | 🎨 FRONT & DOCS | Vues avancées (corbeille, audit), recette finale, README, note de recherche, démo |

---

## 2. Règles générales (valables pour tous les tours)

### 2.1 Qualité et sécurité (obligatoires)
1. **Requêtes préparées PDO partout.** Jamais de variable concaténée dans du SQL.
2. **Échapper toute sortie HTML** : `htmlspecialchars($v, ENT_QUOTES, 'UTF-8')` via une fonction helper `e()`.
3. **Mots de passe** : `password_hash(..., PASSWORD_DEFAULT)` et `password_verify`. Jamais en clair, jamais loggés.
4. **Les droits se vérifient côté serveur** (middleware sur chaque route), jamais seulement en masquant un bouton.
5. **Le rôle n'est jamais lu depuis le formulaire ou l'URL.** Il vient uniquement de la session / de la base.
6. **Validation côté serveur obligatoire** pour tout formulaire (la validation HTML5 côté client est un bonus).
7. **CSRF** : jeton sur tous les formulaires `POST`.
8. **Erreurs** : ne jamais afficher une erreur SQL/PHP brute à l'utilisateur. Journaliser dans `storage/logs/app.log`, afficher un message générique.
9. **Message de connexion générique** : « Identifiants incorrects » (ne pas révéler si l'email existe).
10. **Tri** : `ORDER BY` uniquement via une **liste blanche** de colonnes.
11. **Pas de N+1** : utiliser des `JOIN` pour les pages de détail et les listes.
12. **Secrets hors du code** : configuration dans `.env` (ignoré par Git), exemple fourni dans `.env.example`.

### 2.2 Conventions de code
- Code en **anglais** (noms de classes, variables, tables), textes affichés à l'utilisateur en **français**.
- PSR-12, `declare(strict_types=1);` en tête des fichiers PHP.
- Une classe par fichier, noms en `PascalCase` ; méthodes en `camelCase` ; tables en `snake_case` au singulier.
- Chaque contrôleur : une méthode par action (`index`, `show`, `create`, `store`, `edit`, `update`, `confirmDelete`, `destroy`).
- Commentaires courts et utiles. Pas de code mort, pas de `var_dump` laissé.

### 2.3 Décisions déjà prises (ne pas redemander)
- Le **client** (`customer`) n'est **pas** un utilisateur de l'application : c'est une fiche de données saisie par les employés. Seule la table `user` a des comptes et des mots de passe.
- Quatre rôles : `visitor` (non connecté, pas stocké en base), `user`, `manager`, `admin`.
- Rôle par défaut à l'inscription : `user`. Seul `admin` peut changer un rôle.
- Un `user` ne peut modifier/clôturer que **ses propres** contrats (`rental.user_id`) ; `manager` et `admin` peuvent tous les modifier.
- Suppressions : **confirmation obligatoire** (page ou modale + POST), jamais de suppression par simple lien GET.
- Les dates sont stockées au format `YYYY-MM-DD` (texte ISO) et affichées `jj/mm/aaaa`.
- Les montants sont en **Ariary (MGA)** stockés en entiers (pas de décimales).

### 2.4 Matrice des droits (source de vérité)

| Fonctionnalité | visitor | user | manager | admin |
|---|:-:|:-:|:-:|:-:|
| Accueil, connexion, inscription | ✅ | ✅ | ✅ | ✅ |
| Déconnexion, profil, changer son mot de passe | ❌ | ✅ | ✅ | ✅ |
| Clients : lister, rechercher, détail, créer, modifier | ❌ | ✅ | ✅ | ✅ |
| Clients : supprimer | ❌ | ❌ | ✅ | ✅ |
| Véhicules : lister, détail, historique | ❌ | ✅ | ✅ | ✅ |
| Véhicules : créer, modifier, supprimer | ❌ | ❌ | ✅ | ✅ |
| Catégories et agences : consulter | ❌ | ✅ | ✅ | ✅ |
| Catégories et agences : créer, modifier, supprimer | ❌ | ❌ | ✅ | ✅ |
| Contrats : lister, détail, créer | ❌ | ✅ | ✅ | ✅ |
| Contrats : modifier / clôturer / annuler | ❌ | siens | tous | tous |
| Contrats : supprimer | ❌ | ❌ | ✅ | ✅ |
| Tableau de bord | ❌ | ❌ | ✅ | ✅ |
| Gestion des comptes et des rôles | ❌ | ❌ | ❌ | ✅ |
| Journal des actions, corbeille | ❌ | ❌ | ❌ | ✅ |

### 2.5 Structure du dépôt (à respecter)

```
location-voitures/
├── app/
│   ├── bootstrap.php            # session, config, PDO, helpers, enregistrement Flight
│   ├── routes.php               # toutes les routes
│   ├── config/config.php        # lit .env
│   ├── controllers/             # AuthController, ClientController, VehicleController, ...
│   ├── models/                  # Customer, Vehicle, Rental, User, ... (requêtes SQL)
│   ├── middlewares/             # AuthMiddleware, RoleMiddleware, CsrfMiddleware
│   └── helpers/                 # e(), flash(), csrf_token(), old(), paginate(), format_date()
├── views/
│   ├── layout.php
│   ├── partials/                # breadcrumb.php, empty_state.php, pagination.php
│   ├── auth/ clients/ vehicles/ categories/ agencies/ rentals/
│   ├── dashboard/ profile/ admin/ errors/
├── public/
│   ├── index.php                # point d'entrée (require bootstrap + routes + Flight::start())
│   └── assets/ (css/, js/, img/)
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── app.db                   # ignoré par Git
├── storage/logs/                # ignoré par Git
├── docs/                        # maquettes, schéma, note_recherche.md
├── .env.example
├── .gitignore
├── composer.json
├── HANDOFF.md                   # journal de passage de relais (voir section 3)
├── AGENT_TODO.md                # ce fichier
└── README.md
```

### 2.6 Schéma de la base (référence, à implémenter au Tour 1)

```sql
PRAGMA foreign_keys = ON;

CREATE TABLE user (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'user' CHECK (role IN ('user','manager','admin')),
  is_active INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0,1)),
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE customer (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  last_name TEXT NOT NULL,
  first_name TEXT NOT NULL,
  phone TEXT NOT NULL,
  email TEXT,
  license_number TEXT NOT NULL UNIQUE,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  deleted_at TEXT
);

CREATE TABLE category (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  label TEXT NOT NULL UNIQUE,
  description TEXT
);

CREATE TABLE agency (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  city TEXT NOT NULL,
  address TEXT,
  phone TEXT
);

CREATE TABLE vehicle (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  plate TEXT NOT NULL UNIQUE,
  brand TEXT NOT NULL,
  model TEXT NOT NULL,
  year INTEGER CHECK (year BETWEEN 1990 AND 2100),
  daily_price INTEGER NOT NULL CHECK (daily_price > 0),
  status TEXT NOT NULL DEFAULT 'available' CHECK (status IN ('available','rented','maintenance')),
  category_id INTEGER NOT NULL REFERENCES category(id) ON DELETE RESTRICT,
  agency_id INTEGER NOT NULL REFERENCES agency(id) ON DELETE RESTRICT,
  deleted_at TEXT
);

CREATE TABLE rental (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL REFERENCES customer(id) ON DELETE RESTRICT,
  user_id INTEGER NOT NULL REFERENCES user(id) ON DELETE RESTRICT,
  start_date TEXT NOT NULL,
  end_date TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'ongoing' CHECK (status IN ('ongoing','finished','cancelled')),
  total INTEGER NOT NULL DEFAULT 0 CHECK (total >= 0),
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  deleted_at TEXT,
  CHECK (end_date >= start_date)
);

CREATE TABLE rental_line (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  rental_id INTEGER NOT NULL REFERENCES rental(id) ON DELETE CASCADE,
  vehicle_id INTEGER NOT NULL REFERENCES vehicle(id) ON DELETE RESTRICT,
  days INTEGER NOT NULL CHECK (days > 0),
  applied_daily_price INTEGER NOT NULL CHECK (applied_daily_price > 0)
);

-- Niveau avancé (Tour 4)
CREATE TABLE audit_log (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER REFERENCES user(id),
  action TEXT NOT NULL,
  target_table TEXT NOT NULL,
  target_id INTEGER,
  details TEXT,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE password_reset (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES user(id) ON DELETE CASCADE,
  token_hash TEXT NOT NULL,
  expires_at TEXT NOT NULL,
  used_at TEXT
);

CREATE INDEX idx_rental_customer ON rental(customer_id);
CREATE INDEX idx_rental_dates ON rental(start_date, end_date);
CREATE INDEX idx_line_vehicle ON rental_line(vehicle_id);
CREATE INDEX idx_vehicle_agency ON vehicle(agency_id);
```

### 2.6 bis Routes de référence

```
GET  /                           accueil
GET/POST /register               inscription
GET/POST /login                  connexion
POST /logout                     déconnexion
GET/POST /profile                profil (infos) ; POST /profile/password
GET  /dashboard                  tableau de bord (manager, admin)

GET  /clients                    liste (page, sort, dir, q, filtres)
GET  /clients/new   POST /clients
GET  /clients/@id                détail
GET  /clients/@id/edit   POST /clients/@id
GET  /clients/@id/delete         page de confirmation
POST /clients/@id/delete         suppression

(même schéma pour /vehicles, /categories, /agencies, /rentals)

POST /rentals/@id/finish         clôturer
POST /rentals/@id/cancel         annuler

GET  /admin/users                liste des comptes (admin)
POST /admin/users/@id/role       changer le rôle (admin)
POST /admin/users/@id/toggle     activer / désactiver (admin)

GET  /trash                      corbeille (admin)
POST /trash/@table/@id/restore   restaurer (admin)
POST /trash/@table/@id/purge     supprimer définitivement (admin)
GET  /admin/audit                journal d'audit (admin)
GET/POST /forgot-password        mot de passe oublié
GET/POST /reset-password/@token  réinitialisation mot de passe
```

---

## 3. Workflow Git et passage de relais (OBLIGATOIRE)

Un seul PC est partagé : **l'identité Git est configurée sur Membre A pour les Tours 1 à 4, puis bascule sur Membre B pour les Tours 5 à 8**.

### 3.1 Début de tour
```bash
git checkout main && git pull            # si un remote existe
# Tours 1 à 4 (Membre A - Backend) :
git config user.name "Membre A"  &&  git config user.email "a@exemple.mg"
# Tours 5 à 8 (Membre B - Frontend) :
git config user.name "Membre B"  &&  git config user.email "b@exemple.mg"

git checkout -b tour-N-<theme>           # ex : tour-1-socle-auth
```
> Remplace les noms/emails par ceux des vrais membres (à demander **une seule fois** au tout début, puis les noter dans `HANDOFF.md`).

### 3.2 Pendant le tour
- **Commits petits et fréquents**, un par tâche logique (au moins un commit par tâche cochée).
- Format du message : `type(portée): description` avec les types `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`.
- Ne jamais committer : `.env`, `database/app.db`, `storage/logs/`, `vendor/`.
- Avant chaque commit : `php -l` sur les fichiers PHP modifiés.
- Cocher les cases `[x]` dans ce fichier au fur et à mesure (et committer ce fichier).

### 3.3 Fin de tour (checklist de sortie)
1. Tous les tests manuels du tour (section « Critères de réussite ») passent.
2. `database/schema.sql` + `database/seed.sql` recréent une base **neuve** sans erreur.
3. L'application démarre : `php -S localhost:8000 -t public`.
4. Aucune erreur PHP/SQL visible, aucun `var_dump`, aucun TODO bloquant oublié.
5. Mettre à jour `HANDOFF.md` (modèle section 3.4).
6. Merge :
   ```bash
   git checkout main
   git merge --no-ff tour-N-<theme> -m "merge: tour N terminé"
   git tag tour-N
   git push origin main --tags          # si un remote existe
   ```
7. **Afficher le résumé de passage de relais** (ce qui est fait, ce qui reste, comment tester, pièges connus) puis **s'arrêter**.

### 3.4 Modèle de `HANDOFF.md`

```markdown
# HANDOFF : journal de passage de relais

## Identités Git
- Membre A (Backend) : <nom> <email>
- Membre B (Frontend) : <nom> <email>

## Tour N : <thème> (fait par A|B, date)
**Terminé :** liste courte des fonctionnalités livrées
**Fichiers clés :** chemins importants créés ou modifiés
**Comment tester :** étapes précises + comptes de démo à utiliser
**Reste à faire / limites connues :** ...
**À l'attention du prochain membre :** consignes, pièges, décisions prises
```

---

## 4. Comptes de démonstration (à créer dans `seed.sql`)

| Rôle | Email | Mot de passe (démo uniquement) |
|---|---|---|
| admin | admin@demo.mg | `Admin#2026` |
| manager | gestion@demo.mg | `Gestion#2026` |
| user | agent@demo.mg | `Agent#2026` |
| user | agent2@demo.mg | `Agent2#2026` |

> Les `password_hash` dans `seed.sql` doivent être **générés** avec `password_hash()` (script `database/make_seed_hash.php` fourni, ou génération dans un script PHP de seed). Ne jamais mettre les mots de passe en clair dans la base.

Données de démo minimales : 4 catégories (Citadine, Berline, 4x4, Minibus), 3 agences (Antananarivo, Nosy Be, Toamasina), ~15 véhicules, ~10 clients, ~8 contrats (certains en cours, certains terminés, un annulé, avec des dates passées et futures pour tester le chevauchement).

---

# 5. TÂCHES PAR TOUR

Légende : `[ ]` à faire · `[x]` fait.

---

# PARTIE 1 : MEMBRE A — BACKEND COMPLET (Tours 1 à 4)

> **Consigne générale pour A :** Créer des **vues HTML brutes minimales** (avec un `views/layout.php` basique contenant uniquement la navigation brute, les messages flash et `$content`) afin de pouvoir tester chaque formulaire, liste, action et redirection. **B** viendra remplacer tout le HTML/CSS/JS dans la Partie 2 sans modifier la logique PHP.

---

## 🔧 TOUR 1 [MEMBRE A - BACKEND] : Installation, base de données, authentification, autorisation

**Objectif :** un projet qui démarre, une base de données complète avec données de démo, des comptes qui s'inscrivent / se connectent, et un système de droits solide.

### 1.1 Installation
- [ ] T1.1 Initialiser le dépôt Git (`git init`), créer `.gitignore` (vendor, .env, database/app.db, storage/logs, .DS_Store, IDE).
- [ ] T1.2 `composer init` puis `composer require flightphp/core`. Configurer l'autoload PSR-4 (`App\` → `app/`).
- [ ] T1.3 Créer l'arborescence de la section 2.5 (dossiers vides avec `.gitkeep` si besoin).
- [ ] T1.4 `.env.example` : `APP_ENV=dev`, `DB_PATH=database/app.db`, `SESSION_NAME=locvoiture`.
- [ ] T1.5 `app/bootstrap.php` : charge l'autoload et `.env`, démarre la session sécurisée (`httponly`, `samesite=Lax`), crée la connexion PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `PRAGMA foreign_keys = ON`) et l'enregistre dans Flight (`Flight::set('db', $pdo)` ou `Flight::register`).
- [ ] T1.6 `public/index.php` : require bootstrap + routes, `Flight::start()`.
- [ ] T1.7 Gestionnaire d'erreurs global : en prod, page 500 générique + log dans `storage/logs/app.log` ; en dev, message détaillé autorisé.
- [ ] T1.8 Helpers : `e()`, `flash($type, $msg)` / `get_flash()`, `csrf_token()` / `csrf_field()`, `old($field)` (conserver la saisie), `redirect($url)`, `current_user()`, `format_date()`, `format_money()`.
- [ ] T1.9 Script d'installation `database/install.php` qui crée `app.db` depuis `schema.sql` + `seed.sql`.

### 1.2 Base de données
- [ ] T1.10 Écrire `database/schema.sql` selon la section 2.6 (tables, contraintes, index).
- [ ] T1.11 Écrire `database/seed.sql` avec les données de la section 4 (hash générés par PHP, pas de clair).
- [ ] T1.12 Documenter le schéma dans `docs/schema.md` avec un diagramme (Mermaid `erDiagram` accepté) et la liste des relations 1-N.
- [ ] T1.13 Tester : suppression de `app.db`, ré-exécution des deux scripts, aucune erreur ; vérifier qu'insérer un doublon d'immatriculation ou une date de fin < date de début est refusé.

### 1.3 Authentification
- [ ] T1.14 Modèle `User` : `findByEmail`, `findById`, `create`, `updatePassword`.
- [ ] T1.15 `GET/POST /register` : champs nom, email, mot de passe, confirmation. Validation serveur (email valide et unique, mot de passe ≥ 8 caractères avec lettre + chiffre). Rôle forcé à `user`. Redirection vers `/login` avec message de succès.
- [ ] T1.16 `GET/POST /login` : `password_verify`, message générique, refus si `is_active = 0`, `session_regenerate_id(true)` après succès, stocker uniquement `user_id` en session (relire le rôle depuis la base à chaque requête via `current_user()`).
- [ ] T1.17 `POST /logout` : détruire la session + cookie, redirection `/login`.
- [ ] T1.18 **Limitation des tentatives** : après 5 échecs en 10 minutes (par email + IP), bloquer temporairement (table `login_attempt` ou fichier). Message : « Trop de tentatives, réessayez plus tard ».

### 1.4 Autorisation
- [ ] T1.19 `AuthMiddleware` : si non connecté → flash + redirection `/login` (mémoriser l'URL demandée).
- [ ] T1.20 `RoleMiddleware` : `RoleMiddleware::require(['manager','admin'])` → sinon réponse **403** avec la vue `errors/403`.
- [ ] T1.21 `CsrfMiddleware` : vérifier le jeton sur tout `POST` ; échec → 419/403 avec message clair.
- [ ] T1.22 Squelette de `app/routes.php` : toutes les routes de la section 2.6 bis déclarées avec le **bon middleware**.
- [ ] T1.23 Fonction `can($action, $resource = null)` centralisant la matrice des droits (section 2.4), utilisable dans les contrôleurs ET dans les vues.
- [ ] T1.24 Vues minimales (HTML brut, sans CSS) pour `layout.php`, `register`, `login`, `home`, `errors/403`, `errors/404`, `errors/500`.
- [ ] T1.25 `Flight::map('notFound', ...)` → vue 404.

### Critères de réussite du Tour 1
- [ ] Un visiteur voit `/`, `/login`, `/register`, et est redirigé vers `/login` s'il demande `/clients`.
- [ ] Inscription → compte `user` ; connexion OK ; mauvais mot de passe ET email inconnu donnent le **même** message.
- [ ] Un `user` qui ouvre `/dashboard` ou `/admin/users` reçoit un **403**.
- [ ] Après 5 échecs, la connexion est bloquée temporairement.
- [ ] Un POST sans jeton CSRF est refusé.
- [ ] `app.db` se recrée de zéro sans erreur ; les mots de passe sont hashés en base.

---

## 🔧 TOUR 2 [MEMBRE A - BACKEND] : Backend clients + catalogue + listes avancées

**Objectif :** toute la logique serveur des clients, catégories, agences et véhicules, avec listes paginées, triables, filtrables et recherchables côté serveur. Vues HTML minimales fonctionnelles.

### 2.1 Clients
- [ ] T2.1 Modèle `Customer` : `paginate($page, $perPage, $sort, $dir, $q)`, `count`, `find`, `create`, `update`, `delete`, `hasRentals($id)`.
- [ ] T2.2 `ClientController` : `index`, `show`, `create`, `store`, `edit`, `update`, `confirmDelete`, `destroy`.
- [ ] T2.3 Validation serveur : nom/prénom obligatoires (≤ 80 car.), téléphone au format valide, email facultatif valide, n° de permis obligatoire et **unique** (gérer aussi l'unicité lors de la modification).
- [ ] T2.4 Liste : pagination `LIMIT/OFFSET` (10 par page), **tri avec liste blanche** (`last_name`, `first_name`, `created_at`), **recherche** (`q` sur nom, prénom, téléphone, permis via `LIKE` préparé).
- [ ] T2.5 Détail : `GET /clients/@id` → 404 propre si l'id n'existe pas ; afficher les contrats du client récupérés avec **un seul JOIN** (pas de N+1).
- [ ] T2.6 Suppression : page de confirmation (`GET /clients/@id/delete`) puis `POST`. Si le client a des contrats → **refus avec message clair** (`ON DELETE RESTRICT`), pas d'erreur SQL brute.
- [ ] T2.7 Droits : `user` peut créer/modifier ; seul `manager`/`admin` peut supprimer.

### 2.2 Catégories et agences
- [ ] T2.8 Modèles et contrôleurs CRUD pour `category` et `agency` (même schéma d'actions, confirmation de suppression, refus si des véhicules y sont rattachés).
- [ ] T2.9 Validation : libellé unique (catégorie), nom et ville obligatoires (agence).
- [ ] T2.10 Droits : lecture pour tous les connectés, écriture pour `manager`/`admin`.

### 2.3 Véhicules
- [ ] T2.11 Modèle `Vehicle` : liste paginée avec **JOIN** sur `category` et `agency`, tri (liste blanche : `plate`, `brand`, `daily_price`, `status`), recherche (`q` sur plaque, marque, modèle), **filtres** `category_id`, `agency_id`, `status`.
- [ ] T2.12 `VehicleController` CRUD complet ; validation : plaque unique, prix > 0, année plausible, statut dans la liste, catégorie et agence existantes.
- [ ] T2.13 Détail véhicule : infos + historique de location (JOIN `rental_line` ↔ `rental` ↔ `customer`).
- [ ] T2.14 Suppression : refus si le véhicule apparaît dans un contrat ; message clair.

### 2.4 Transverse & Vues brutes
- [ ] T2.15 Helper `paginate()` qui renvoie `['items', 'page', 'pages', 'total', 'per_page']`, et conserve les paramètres de recherche/tri/filtre dans les liens.
- [ ] T2.16 Les paramètres invalides (page négative, tri non autorisé, id non numérique) sont **ramenés à une valeur sûre** ou provoquent un 404, jamais une erreur SQL.
- [ ] T2.17 Messages flash de succès/erreur après chaque action + vues HTML minimales (listes, formulaires, détails, suppressions) pour clients, catégories, agences et véhicules.

### Critères de réussite du Tour 2
- [ ] Création, modification, suppression d'un client avec confirmation ; id inexistant → 404.
- [ ] Doublon de n° de permis → message d'erreur clair, saisie conservée.
- [ ] Supprimer un client qui a des contrats → refus propre.
- [ ] Liste clients : page 2 fonctionne, tri sur colonne, recherche, et le tri s'applique à **toute** la liste.
- [ ] Liste véhicules : filtres agence + catégorie + statut combinables avec la recherche.
- [ ] Essayer `?sort=password_hash` ou `?sort=id;DROP TABLE` ne casse rien.
- [ ] Un `user` ne peut pas supprimer un véhicule (403 côté serveur).

---

## 🔧 TOUR 3 [MEMBRE A - BACKEND] : Contrats de location, fiches détail, indicateurs, profil

**Objectif :** le cœur métier (contrats avec règle de chevauchement et transaction), les requêtes du tableau de bord, et le backend du profil et de l'administration des comptes.

### 3.1 Contrats
- [ ] T3.1 Modèle `Rental` : liste paginée avec JOIN (client, employé), tri (`start_date`, `end_date`, `total`, `status`), recherche (n° de contrat, nom du client), filtres (`status`, `agency_id` via véhicule, période `from`/`to`).
- [ ] T3.2 `RentalController::create/store` : formulaire avec choix du client, dates de début/fin, **une ou plusieurs lignes de véhicules**.
- [ ] T3.3 Validation serveur : dates valides, début ≥ aujourd'hui (ou règle documentée), fin ≥ début, au moins un véhicule, véhicules existants et non supprimés, statut ≠ `maintenance`.
- [ ] T3.4 **Règle métier de chevauchement** : un véhicule ne peut pas être dans deux contrats `ongoing` dont les périodes se chevauchent (condition : `new_start <= existing_end AND new_end >= existing_start`). Refus avec message nommant le véhicule et la période en conflit.
- [ ] T3.5 **Transaction** : insertion du contrat + de toutes les lignes dans `beginTransaction/commit` avec `rollBack` en cas d'erreur. Le **total est calculé côté serveur** (`days × applied_daily_price`, `days` = différence de dates + 1), jamais lu depuis le formulaire. `applied_daily_price` est copié depuis `vehicle.daily_price` au moment de la création.
- [ ] T3.6 `user_id` du contrat = utilisateur connecté (jamais envoyé par le formulaire).
- [ ] T3.7 **Anti double envoi** : jeton de formulaire à usage unique (en plus du CSRF) ; un second envoi du même formulaire ne crée pas de second contrat.
- [ ] T3.8 `POST /rentals/@id/finish` et `/cancel` : changent le statut ; un `user` ne peut agir que sur **ses** contrats (sinon 403) ; `manager`/`admin` sur tous. Un contrat déjà terminé/annulé ne peut plus changer d'état.
- [ ] T3.9 Modification d'un contrat `ongoing` (dates, lignes) avec les mêmes règles (chevauchement en excluant le contrat lui-même, transaction).
- [ ] T3.10 Suppression d'un contrat : `manager`/`admin` seulement, avec confirmation.
- [ ] T3.11 **Détail contrat** : une requête JOIN pour client + employé + lignes + véhicules ; 404 si id inexistant.
- [ ] T3.12 Statut `rented` d'un véhicule : décider et documenter (dans `HANDOFF.md`) si le statut est stocké ou **calculé** à partir des contrats en cours ; privilégier le calcul pour éviter les incohérences.

### 3.2 Tableau de bord (requêtes et variables passées à la vue)
- [ ] T3.13 `DashboardModel` : nombre de contrats en cours, véhicules disponibles (aujourd'hui), chiffre d'affaires du mois (contrats non annulés), taux d'occupation du parc, liste des contrats en retard (`end_date < today` et `ongoing`), et une **série mensuelle** du chiffre d'affaires sur 6 mois (passée à la vue en tableau/JSON).
- [ ] T3.14 `GET /dashboard` : accepte une période (`from`, `to`) validée ; les chiffres doivent être **cohérents avec les listes** (mêmes règles de filtre). Indiquer la date/heure de calcul des chiffres.

### 3.3 Profil, comptes & Vues brutes
- [ ] T3.15 `GET/POST /profile` : modifier nom et email (unicité vérifiée). Si l'email change, exiger le **mot de passe actuel**.
- [ ] T3.16 `POST /profile/password` : exiger l'**ancien** mot de passe, nouveau ≥ 8 caractères, confirmation ; `session_regenerate_id`. Le rôle n'est **jamais** modifiable depuis le profil.
- [ ] T3.17 `GET /admin/users` : liste paginée des comptes (admin). `POST /admin/users/@id/role` et `/toggle` : changer le rôle, activer/désactiver. Un admin ne peut pas se rétrograder ni se désactiver lui-même.
- [ ] T3.18 Vues HTML minimales pour `rentals` (liste, création/édition avec plusieurs lignes, détail), `dashboard` (affichage brut des KPI et données JSON), `profile` et `admin/users`.

### Critères de réussite du Tour 3
- [ ] Créer un contrat avec 2 véhicules : total correct, calculé côté serveur.
- [ ] Re-louer le même véhicule sur une période qui chevauche → refus avec message précis ; sur une période adjacente → accepté.
- [ ] Si une ligne échoue, **aucun** contrat partiel n'est enregistré (rollback).
- [ ] Double clic sur « Créer » → un seul contrat.
- [ ] Un `user` ne peut pas clôturer le contrat d'un autre `user` (403), un `manager` le peut.
- [ ] Le total « contrats en cours » du dashboard = le nombre de la liste filtrée sur `ongoing`.
- [ ] Changer le mot de passe sans l'ancien échoue ; envoyer `role=admin` dans le profil n'a aucun effet.

---

## 🔧 TOUR 4 [MEMBRE A - BACKEND] : Niveau avancé + audit de sécurité + Passage de relais final à B

**Objectif :** terminer l'intégralité du backend avec les fonctionnalités avancées (corbeille, journal d'audit, mot de passe oublié) et réaliser un audit de sécurité complet avant de céder le projet au Membre B.

### 4.1 Suppression logique et corbeille
- [ ] T4.1 Remplacer le `DELETE` par `UPDATE ... SET deleted_at = datetime('now')` pour `customer`, `vehicle`, `rental`. **Toutes** les requêtes de lecture existantes filtrent `deleted_at IS NULL`.
- [ ] T4.2 Routes `GET /trash` (admin), `POST /trash/@table/@id/restore`, `POST /trash/@table/@id/purge` (suppression définitive, confirmation).
- [ ] T4.3 Règle de cohérence : restaurer un client restaure-t-il ses contrats ? Décider, documenter et tester ; empêcher de restaurer un contrat dont le client est supprimé.
- [ ] T4.4 Contrainte `UNIQUE` (plaque, permis) vs suppression logique : décider (index unique partiel `WHERE deleted_at IS NULL` ou message de restauration) et documenter.

### 4.2 Journal des actions
- [ ] T4.5 Fonction `audit($action, $table, $id, $details)` appelée à chaque création, modification, suppression, restauration, connexion échouée/réussie, changement de rôle.
- [ ] T4.6 `GET /admin/audit` (admin) : liste paginée avec filtres (utilisateur, action, table, période).
- [ ] T4.7 Historique d'un contrat : passer les entrées d'audit liées à la vue détail contrat.

### 4.3 Mot de passe oublié & Vues brutes
- [ ] T4.8 `GET/POST /forgot-password` : génère un jeton aléatoire (`random_bytes`), **stocke uniquement son hash**, expiration (ex. 30 min), usage unique. Réponse **identique** que l'email existe ou non.
- [ ] T4.9 `GET/POST /reset-password/@token` : vérifie hash, expiration, non-utilisation ; change le mot de passe ; invalide le jeton.
- [ ] T4.10 Envoi d'email : si aucun serveur SMTP n'est configuré, **écrire le lien dans `storage/logs/mail.log`** (mode dev).
- [ ] T4.11 Vues HTML minimales pour `trash`, `admin/audit`, `forgot-password` et `reset-password`.

### 4.4 Audit de sécurité (relecture complète du Backend)
- [ ] T4.12 Lister **toutes** les routes (`routes.php`) dans un tableau `docs/securite.md` : méthode, URL, middleware, rôle requis, vérifié ✅. Aucune route ne doit être oubliée.
- [ ] T4.13 Chercher dans le code : concaténations SQL, sorties non échappées, `$_GET/$_POST` utilisés sans validation, `var_dump/print_r`, secrets en dur.
- [ ] T4.14 Tester les attaques de base manuellement : accès par id d'un autre utilisateur, forcer une URL admin avec un compte `user`, POST sans CSRF, XSS dans un nom de client (`<script>alert(1)</script>`), paramètres de tri malveillants.
- [ ] T4.15 Vérifier les en-têtes/cookies de session (`HttpOnly`, `SameSite`), régénération d'id, expiration de session par inactivité (ex. 2 h).
- [ ] T4.16 Rédiger `docs/securite.md` : ce qui a été vérifié, ce qui reste ouvert, et documenter dans `HANDOFF.md` **toutes les variables passées aux vues** pour faciliter le travail de B.

### Critères de réussite du Tour 4 (Fin du Backend)
- [ ] Supprimer un client le fait disparaître des listes ; il apparaît dans la corbeille ; restauration OK.
- [ ] Chaque action sensible laisse une trace dans le journal, visible par l'admin uniquement.
- [ ] Le lien de réinitialisation expire, ne marche qu'une fois, et ne révèle pas si l'email existe.
- [ ] `docs/securite.md` liste toutes les routes avec leur protection.
- [ ] Le script XSS saisi dans un champ s'affiche en **texte** et ne s'exécute pas.
- [ ] **100 % du Backend est opérationnel.** Passage de relais complet à **Membre B**.

---
---

# PARTIE 2 : MEMBRE B — FRONTEND, DESIGN, DOCS & RECETTE (Tours 5 à 8)

> **Consigne générale pour B :** Tout le backend est déjà fonctionnel. Ton objectif est d'habiller toutes les vues existantes avec un design system professionnel, d'ajouter l'ergonomie JS/UX, de produire les maquettes et la documentation, et de mener la recette finale. **Ne pas modifier les contrôleurs/modèles de A** sauf bug bloquant (le signaler dans `HANDOFF.md`).

---

## 🎨 TOUR 5 [MEMBRE B - FRONTEND & DOCS] : Design system, maquettes, layout & vues Auth/Erreurs

**Objectif :** donner à l'application une identité visuelle cohérente, une navigation claire par rôle, des maquettes documentées, et refaire le socle visuel (`layout`, `auth`, `errors`).

### 5.1 Conception et maquettes (dans `docs/`)
- [ ] T5.1 `docs/design.md` : 2 **personas** (ex. agent de comptoir pressé, gestionnaire qui suit l'activité) avec objectifs et frustrations.
- [ ] T5.2 `docs/design.md` : **parcours utilisateur** « louer une voiture à un client » (étapes, écrans, points de friction).
- [ ] T5.3 `docs/design.md` : **organisation du menu** par rôle (qui voit quoi), justification.
- [ ] T5.4 **Charte graphique** : palette (couleurs principales, secondaires, états succès/erreur/alerte), typographie, logo simple (SVG), ton éditorial. Documenter dans `docs/design.md`.
- [ ] T5.5 **Grille, échelle d'espacement (ex. 4/8/16/24/32), hiérarchie typographique** (h1 à h4, corps, légende).
- [ ] T5.6 **Contrastes** : vérifier que les couleurs texte/fond respectent le contraste minimal recommandé (WCAG) et **citer la source** avec la valeur. **Taille minimale des zones tactiles** : citer la source et la valeur. Si l'accès au web est impossible, écrire « SOURCE À AJOUTER » plutôt qu'inventer.
- [ ] T5.7 Maquettes (wireframes en ASCII/Markdown ou HTML statiques dans `docs/maquettes/`) : connexion, inscription, accueil, liste clients, détail client, formulaire client, confirmation de suppression, formulaire de contrat, dashboard.

### 5.2 Design system (CSS & JS de base)
- [ ] T5.8 `public/assets/css/app.css` avec **variables CSS** (`--color-primary`, `--space-2`, etc.) issues de la charte.
- [ ] T5.9 Composants : boutons (primaire, secondaire, danger, désactivé, chargement), champs de formulaire (normal, focus, erreur, désactivé), tableaux, cartes, badges de statut, alertes (succès, erreur, info, avertissement), pagination, fil d'Ariane.
- [ ] T5.10 Page de démo `docs/maquettes/design-system.html` montrant **tous les états** de chaque composant.
- [ ] T5.11 Responsive : lisible sur mobile (menu repliable, tableaux défilants horizontalement).
- [ ] T5.12 Accessibilité de base : `lang="fr"`, labels liés aux champs, focus visible, `alt` sur les images, ne jamais signaler par la couleur seule (icône ou texte en plus).
- [ ] T5.13 Petit JS (`public/assets/js/app.js`) : désactiver le bouton submit après le premier clic (anti double envoi côté interface), fermeture des alertes, menu mobile.

### 5.3 Intégration dans l'application (Socle & Auth)
- [ ] T5.14 Refaire `views/layout.php` : en-tête, **menu qui dépend du rôle** (utiliser `can()` de A), zone des messages flash, contenu, pied de page, lien vers le CSS/JS. Afficher nom + rôle de l'utilisateur connecté et le bouton Déconnexion (formulaire POST + CSRF).
- [ ] T5.15 Partials réutilisables : `views/partials/breadcrumb.php` (fil d'Ariane), `views/partials/empty_state.php` (« Aucun résultat » avec action suggérée) et `views/partials/pagination.php` (page courante, total de pages, URL conservant la query string).
- [ ] T5.16 Refaire les vues `home`, `auth/login`, `auth/register` avec le design (erreurs par champ, saisie conservée via `old()`).
- [ ] T5.17 Refaire les vues d'erreur `errors/403`, `errors/404`, `errors/500` : message clair, lien « Retour à l'accueil », sans détail technique.

### Critères de réussite du Tour 5
- [ ] Le menu change selon le rôle (visiteur, user, manager, admin) ; les liens interdits n'apparaissent pas.
- [ ] Login/inscription : erreurs claires par champ, saisie conservée après erreur.
- [ ] 403, 404 et 500 sont propres et cohérentes avec le design.
- [ ] Le site est utilisable sur écran étroit (mobile).
- [ ] `docs/design.md` contient personas, parcours, menu, charte, grille, contrastes.

---

## 🎨 TOUR 6 [MEMBRE B - FRONTEND & DOCS] : Vues clients et catalogue, listes, fiches détail

**Objectif :** transformer toutes les vues minimales des clients, catégories, agences et véhicules en écrans soignés, cohérents avec le design system.

- [ ] T6.1 **Liste clients** : tableau, en-têtes de colonnes cliquables avec indicateur de tri (▲/▼ + texte accessible), champ de recherche, pagination (partial), compteur « X résultats », état vide (partial).
- [ ] T6.2 **Conservation de l'état** : tri, recherche, filtres et page restent dans l'URL ; le bouton « Retour à la liste » depuis un détail ramène à la **même** liste filtrée (transmettre `?back=` ou utiliser le referer assaini).
- [ ] T6.3 **Détail client** : bloc informations, tableau des contrats liés, boutons d'action **affichés selon le rôle** (`can()`), fil d'Ariane, « Retour à la liste ».
- [ ] T6.4 **Formulaire client** (création/modification) : champs typés (`tel`, `email`), labels, aide contextuelle, erreurs sous chaque champ, saisie conservée, boutons Enregistrer / Annuler, anti double envoi.
- [ ] T6.5 **Confirmation de suppression** : page claire rappelant l'élément concerné, bouton danger + bouton Annuler.
- [ ] T6.6 Même travail pour **catégories** et **agences** (liste simple + formulaire + confirmation).
- [ ] T6.7 **Liste véhicules** : filtres (agence, catégorie, statut) dans un bloc de filtres avec boutons Appliquer / Réinitialiser, badges de statut colorés **avec texte**, prix formaté en Ar.
- [ ] T6.8 **Détail véhicule** : infos, badge de statut, historique de location, actions selon le rôle.
- [ ] T6.9 **Formulaire véhicule** : listes déroulantes catégorie/agence, validation visuelle.
- [ ] T6.10 Recherche : ajouter un **délai (debounce ~300 ms)** si la recherche se déclenche à la frappe ; sinon bouton « Rechercher » (justifier dans `docs/design.md`).
- [ ] T6.11 Tests d'accessibilité manuels : navigation clavier, focus visible, contrastes.
- [ ] T6.12 Mettre à jour `docs/design.md` avec les descriptions des écrans réalisés et les états de composants utilisés.

### Critères de réussite du Tour 6
- [ ] Parcours complet client : liste → recherche → détail → modifier → retour à la même liste filtrée.
- [ ] Les boutons interdits n'apparaissent pas, **et** forcer l'URL donne toujours un 403.
- [ ] Liste vide : message utile, pas de tableau vide muet.
- [ ] Toutes les pages sont utilisables au clavier et sur mobile.

---

## 🎨 TOUR 7 [MEMBRE B - FRONTEND & DOCS] : Vues contrats, dashboard, profil, retour utilisateur

**Objectif :** toutes les interfaces du cœur métier (contrats, tableau de bord avec graphique, profil, gestion des comptes) et une expérience utilisateur complète.

- [ ] T7.1 **Liste contrats** : tableau (n°, client, période, nb véhicules, total, statut en badge texte+icône), filtres (statut, période, agence), recherche, tri, pagination, état vide.
- [ ] T7.2 **Formulaire de contrat** : sélecteur de client, dates, **ajout/suppression dynamique de lignes véhicule** (JS simple), affichage du **total estimé** en direct (indicatif ; le vrai total reste calculé côté serveur), messages d'erreur de chevauchement lisibles.
- [ ] T7.3 **Détail contrat** : récapitulatif client, employé, lignes, total, historique de statut ; boutons Clôturer / Annuler / Modifier / Supprimer **selon rôle et propriété**, avec confirmation pour les actions destructrices.
- [ ] T7.4 **Dashboard** : cartes d'indicateurs (contrats en cours, véhicules disponibles, CA du mois, taux d'occupation), avec la **date de calcul** visible ; sélecteur de période.
- [ ] T7.5 **Graphique** : CA mensuel sur 6 mois (barres), avec **bibliothèque justifiée** dans `docs/design.md` (ex. Chart.js, chargée localement ou via CDN) ; données passées par le serveur en JSON ; texte alternatif / tableau de secours accessible.
- [ ] T7.6 **Alertes** du dashboard (contrats en retard) avec lien direct vers la liste filtrée.
- [ ] T7.7 **Profil** : une seule page regroupant informations personnelles et changement de mot de passe (deux formulaires distincts), messages clairs.
- [ ] T7.8 **Admin des comptes** : liste, changement de rôle (liste déroulante + confirmation), activer/désactiver.
- [ ] T7.9 **États par écran** : pour chaque écran de liste/formulaire, vérifier et implémenter : chargement (bouton désactivé + libellé « Enregistrement… »), succès (flash), erreur (flash + champs), vide.
- [ ] T7.10 Mettre à jour `docs/design.md` : choix du type de graphique justifié (pourquoi barres pour un CA mensuel), indicateurs choisis et pourquoi pour ce métier.

### Critères de réussite du Tour 7
- [ ] Scénario complet au comptoir : créer un client → créer un contrat à 2 véhicules → le retrouver dans la liste → ouvrir le détail → clôturer.
- [ ] Le dashboard n'est visible que par `manager`/`admin` ; un `user` qui force l'URL reçoit un 403.
- [ ] Le graphique s'affiche, a un texte de secours et des chiffres cohérents avec les cartes.
- [ ] Toutes les actions donnent un retour visible (succès/erreur/chargement).

---

## 🎨 TOUR 8 [MEMBRE B - FRONTEND & DOCS] : Vues avancées, recette finale, documentation, livrables

**Objectif :** terminer les écrans avancés, tester l'ensemble comme un correcteur, et finaliser tous les livrables.

### 8.1 Interfaces avancées
- [ ] T8.1 Page **Corbeille** (`views/admin/trash.php` : onglets Clients / Véhicules / Contrats, boutons Restaurer / Supprimer définitivement avec confirmation).
- [ ] T8.2 Page **Journal des actions** (`views/admin/audit.php` : tableau filtrable, pagination, lecture claire des détails).
- [ ] T8.3 Pages **Mot de passe oublié** et **Réinitialisation** (`views/auth/forgot_password.php`, `reset_password.php` : messages neutres, erreurs claires).
- [ ] T8.4 Bloc « Historique d'audit » sur la fiche détail contrat.

### 8.2 Recette (tester comme un correcteur)
- [ ] T8.5 Rejouer la **démonstration attendue** dans l'ordre : (1) s'inscrire, (2) créer un client, (3) créer un contrat, (4) filtrer une liste, (5) tenter une action interdite, (6) supprimer avec confirmation, (7) consulter le dashboard. Noter chaque anomalie dans `docs/recette.md` et la corriger.
- [ ] T8.6 Matrice de test **rôle × route** : pour chaque rôle, tenter chaque page/action ; consigner dans `docs/recette.md`.
- [ ] T8.7 Cas limites : id inexistant, formulaire vide, double clic, dates incohérentes, chevauchement, liste vide, très longue valeur, caractères spéciaux et accents.
- [ ] T8.8 Vérifier qu'**aucune erreur technique** (SQL, chemin de fichier, trace PHP) n'est visible en mode production (`APP_ENV=prod`).
- [ ] T8.9 Test d'utilisabilité : décrire dans `docs/recette.md` un test avec 2-3 personnes extérieures (ou, à défaut, un scénario de test prévu) et les améliorations qui en découlent. Si non réalisé, écrire « À RÉALISER ».

### 8.3 Note de recherche
- [ ] T8.10 Créer `docs/note_recherche.md` : pour **chaque piste** du cahier des charges, une réponse de **3 à 5 lignes** avec **au moins une source fiable** (documentation PHP, OWASP, MDN, W3C/WCAG, documentation Flight, SQLite…). Pistes :
  1. Stockage sécurisé d'un mot de passe ; 2. session ou jeton ; 3. authentification vs autorisation et où vérifier les droits ; 4. route et adresse inexistante ; 5. pagination client vs serveur ; 6. tri/filtre sans tout charger ; 7. problème N+1 et identifiant inexistant ; 8. où valider les données et double envoi ; 9. suppression logique vs définitive et données liées ; 10. indicateurs et choix du graphique ; 11. modifications nécessitant une vérification supplémentaire ; 12. états d'un écran et erreur sans détail technique ; 13. design : persona, parcours, menu, charte, grille, contraste minimal, zone tactile, design system, états, outils de maquette, test avec peu d'utilisateurs.
- [ ] T8.11 **Règles d'honnêteté** : toute valeur chiffrée (contraste, taille, durée) est appuyée par une source citée ; **ne jamais inventer une source ni une URL**. Si l'accès au web est impossible, écrire « SOURCE À VÉRIFIER ».
- [ ] T8.12 **Justifier chaque choix technique** (Flight, PDO, SQLite, bibliothèque de graphiques, CSS maison ou framework) dans une section dédiée.
- [ ] T8.13 Section « **Points laissés ouverts ou non résolus** » : lister honnêtement les limites connues.

### 8.4 Livrables finaux
- [ ] T8.14 `README.md` complet : présentation, membres, prérequis (PHP, extensions `pdo_sqlite`, Composer), installation pas à pas, création de la base, lancement, comptes de démo, structure, liste des fonctionnalités par niveau, tests, points ouverts.
- [ ] T8.15 Tester l'installation **depuis zéro** (clone propre dans un autre dossier) en suivant uniquement le README.
- [ ] T8.16 Vérifier la présence des livrables : dépôt Git propre avec historique lisible et README ; `database/schema.sql` + `seed.sql` ; maquettes dans `docs/` ; application fonctionnelle ; note de recherche avec sources.
- [ ] T8.17 Écrire `docs/script_demo.md` : le script de la démo (qui parle, quoi montrer, dans quel ordre, comptes à utiliser) pour que **les deux** membres puissent présenter l'ensemble.
- [ ] T8.18 Dernier passage : `git status` propre, tag final `v1.0`, `HANDOFF.md` à jour.

### Critères de réussite du Tour 8
- [ ] La démo complète se déroule sans erreur, du début à la fin, avec les comptes de démo.
- [ ] Un clone neuf s'installe en suivant le README seul.
- [ ] `docs/` contient : `design.md`, `schema.md`, `securite.md`, `recette.md`, `note_recherche.md`, `script_demo.md`, maquettes.
- [ ] Aucune source inventée ; les points non vérifiés sont signalés.

---

## 6. Si l'agent est bloqué ou hésite

1. **Ne pas inventer** : une règle manquante se décide en suivant la section 2.3, puis se note dans `HANDOFF.md`.
2. Une dépendance entre membres (ex. B a besoin d'une donnée que A n'a pas prévue) : **ne pas contourner la logique serveur** ; faire le minimum côté vue et ajouter un point « À l'attention de A » dans `HANDOFF.md`.
3. Un bug trouvé dans le travail de l'autre membre : le corriger **seulement s'il bloque**, avec un commit `fix(...)` explicite, et le signaler dans `HANDOFF.md`.
4. En cas de doute sur la sécurité, choisir l'option **la plus restrictive**.
5. Si une tâche est trop grosse, la découper en sous-tâches cochées dans ce fichier.

## 7. Pièges à éviter (rappel du cours)

- Mot de passe en clair en base · jeton sans expiration · erreur de connexion trop précise · aucune limite de tentatives · secret écrit dans le code.
- Contrôle des droits uniquement côté interface · rôle envoyé par le client · route oubliée · accès aux données d'autrui par l'id · trop de rôles à maintenir.
- Même menu pour tous les rôles · aucun retour arrière · liens morts · état perdu au rafraîchissement.
- Tout charger d'un coup · tri limité à la page courante · liste vide sans message · filtres perdus au retour.
- Identifiant inexistant non géré · requêtes N+1 · données sensibles exposées · lien impossible à partager.
- Validation côté client seulement · message d'erreur vague · double envoi · saisie perdue après une erreur.
- Aucune confirmation avant suppression · données liées orphelines · cascade mal maîtrisée · restauration impossible.
- Trop d'indicateurs · chiffres sans date · calculs lourds à chaque ouverture · totaux différents de ceux des listes.
- Mot de passe changé sans l'ancien · rôle modifiable depuis le profil · e-mail modifié sans vérification.
- Erreur technique affichée telle quelle · chargement sans fin · message qui disparaît trop vite · couleur seule pour signaler.