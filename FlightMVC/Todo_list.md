# Application de gestion de location de voitures

Projet en binôme · ITUniversity · Décembre 2026
Stack : **PHP + Flight (flightphp/core) + SQLite (PDO)**

**Membres du binôme :**
- Membre A : _nom_ (base de données, sécurité, logique serveur)
- Membre B : _nom_ (interface, maquettes, vues, tableau de bord)

> Les rôles A/B s'échangent à chaque étape pour la relecture croisée. Les deux membres doivent savoir présenter l'ensemble du projet.

---

## 1. Contexte

Une agence de location de voitures veut une application web pour gérer ses **clients**, ses **véhicules** et ses **contrats de location**, répartis sur plusieurs **agences**.

Correspondance avec le cahier des charges :

| Cahier des charges | Notre projet |
|---|---|
| User | Compte utilisateur (employé, gestionnaire, admin) |
| Customer | Client (loueur) |
| Category | Catégorie de véhicule (citadine, 4x4, minibus, utilitaire) |
| Product | Véhicule |
| Order | Contrat de location |
| OrderLine | Ligne de contrat (un véhicule loué sur le contrat) |
| (ajout) Agency | Agence (point de retrait / retour) |
| (avancé) AuditLog | Journal des actions |

---

## 2. Installation et lancement

```bash
git clone <url-du-depot>
cd location-voitures
composer install
sqlite3 database/app.db < database/schema.sql
sqlite3 database/app.db < database/seed.sql
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000

Comptes de démonstration (à compléter après `seed.sql`) :

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@demo.mg | _à définir_ |
| Gestionnaire | gestion@demo.mg | _à définir_ |
| Utilisateur | agent@demo.mg | _à définir_ |

---

## 3. Structure du projet

```
location-voitures/
├── app/
│   ├── config/          # config.php (chemin DB, clé de session)
│   ├── controllers/     # ClientController, VehicleController, RentalController...
│   ├── middlewares/     # AuthMiddleware, RoleMiddleware, CsrfMiddleware
│   ├── models/          # requêtes SQL (une classe par entité)
│   └── routes.php       # toutes les routes Flight
├── views/
│   ├── layout.php       # menu, messages, pied de page
│   ├── auth/ clients/ vehicles/ rentals/ dashboard/ profile/ errors/
├── public/
│   ├── index.php        # point d'entrée
│   └── assets/          # css, js, images
├── database/
│   ├── schema.sql
│   └── seed.sql
├── docs/                # maquettes, schéma de données, note de recherche
├── composer.json
└── README.md
```

---

## 4. Rôles et droits (à valider ensemble)

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|:-:|:-:|:-:|:-:|
| Voir la page d'accueil / connexion / inscription | ✅ | ✅ | ✅ | ✅ |
| Voir la liste des clients et véhicules | ❌ | ✅ | ✅ | ✅ |
| Créer / modifier un client | ❌ | ✅ | ✅ | ✅ |
| Créer un contrat de location | ❌ | ✅ | ✅ | ✅ |
| Supprimer un client | ❌ | ❌ | ✅ | ✅ |
| CRUD véhicules, catégories, agences | ❌ | ❌ | ✅ | ✅ |
| Voir le tableau de bord | ❌ | ❌ | ✅ | ✅ |
| Gérer les comptes et les rôles | ❌ | ❌ | ❌ | ✅ |

> À ajuster et justifier dans la note de recherche. Les droits sont toujours vérifiés **côté serveur**.

---

## 5. Modèle de données (proposition à affiner)

| Table | Attributs principaux |
|---|---|
| `user` | id, nom, email (UNIQUE), password_hash, role (CHECK), created_at |
| `customer` | id, nom, prenom, telephone, email, numero_permis (UNIQUE), deleted_at |
| `category` | id, libelle (UNIQUE), description |
| `agency` | id, nom, ville, adresse, telephone |
| `vehicle` | id, immatriculation (UNIQUE), marque, modele, annee, prix_jour (CHECK > 0), statut, category_id, agency_id, deleted_at |
| `rental` | id, customer_id, user_id, date_debut, date_fin (CHECK >= date_debut), statut (en cours / terminé / annulé), total, created_at |
| `rental_line` | id, rental_id, vehicle_id, nb_jours, prix_jour_applique |
| `audit_log` (avancé) | id, user_id, action, table_cible, id_cible, created_at |

Relations 1-N : catégorie → véhicules · agence → véhicules · client → contrats · contrat → lignes · véhicule → lignes.

---

# 6. TO-DO DÉTAILLÉE

Légende : **[A]** = membre A · **[B]** = membre B · **[A+B]** = ensemble

## Étape 0 : Préparation

- [ ] **[A+B]** Choisir et valider le contexte (nom de l'agence, ville, agences fictives)
- [ ] **[A+B]** Créer le dépôt Git, ajouter les deux membres
- [ ] **[A+B]** Définir les règles Git : branche `main` protégée, une branche `feature/xxx` par tâche, pull request relue par l'autre membre
- [ ] **[A]** Initialiser le projet : `composer init`, `composer require flightphp/core`
- [ ] **[A]** Créer l'arborescence de dossiers (voir section 3)
- [ ] **[A]** Configurer `public/index.php` et vérifier qu'une route « Hello » fonctionne
- [ ] **[A]** Enregistrer la connexion PDO SQLite dans Flight (`Flight::register('db', 'PDO', ['sqlite:...'])`), avec `PDO::ERRMODE_EXCEPTION`
- [ ] **[B]** Lire tout le cahier des charges et les slides « besoins fondamentaux », lister tous les écrans à maquetter
- [ ] **[A+B]** Remplir le tableau des droits par rôle (section 4)
- [ ] **[A+B]** Répartir les pistes de recherche (section 7) entre A et B
- [ ] **[A+B]** Compléter ce README (noms, installation testée)

## Étape 1 : Socle (Niveau 1)

### 1.1 Base de données [A]
- [ ] Dessiner le schéma (MCD ou diagramme de tables) et le placer dans `docs/`
- [ ] Définir pour chaque table : attributs, types, clés primaires, clés étrangères
- [ ] Écrire `database/schema.sql` avec `PRAGMA foreign_keys = ON`
- [ ] Ajouter les contraintes : `NOT NULL`, `UNIQUE` (email, immatriculation, permis), `CHECK` (rôle, prix > 0, date_fin >= date_debut)
- [ ] Décider le comportement des clés étrangères (`ON DELETE RESTRICT` ou suppression logique) et le justifier
- [ ] Écrire `database/seed.sql` : 4 comptes (un par rôle), ~10 clients, 4 catégories, 3 agences, ~15 véhicules, ~8 contrats
- [ ] Tester : créer la base de zéro avec les deux scripts, sans erreur
- [ ] **[B]** Relire le schéma et vérifier que chaque écran a bien ses données

### 1.2 Authentification [A]
- [ ] Page et route d'**inscription** (`GET/POST /register`)
- [ ] Validation côté serveur : email valide et unique, mot de passe de longueur minimale
- [ ] Stocker le mot de passe avec `password_hash()` (jamais en clair)
- [ ] Page et route de **connexion** avec `password_verify()`
- [ ] Message d'erreur **générique** (« Identifiants incorrects »), sans dire si l'email existe
- [ ] `session_regenerate_id()` après connexion
- [ ] **Déconnexion** (détruire la session)
- [ ] Limiter les tentatives de connexion (ex. compteur par session/IP + délai)
- [ ] Le rôle par défaut à l'inscription est « Utilisateur » (jamais choisi par le client)

### 1.3 Autorisation [A]
- [ ] Middleware `AuthMiddleware` : redirige vers `/login` si non connecté
- [ ] Middleware `RoleMiddleware` : refuse (403) si le rôle n'a pas le droit
- [ ] Appliquer les middlewares sur **chaque** route sensible, pages ET actions POST/DELETE
- [ ] Vérifier la propriété des données (pas d'accès aux données d'autrui en changeant l'id)
- [ ] Page 403 « Accès refusé » propre

### 1.4 Maquettes et navigation [B]
- [ ] Définir 2 personas (ex. agent de comptoir, gestionnaire)
- [ ] Dessiner un parcours utilisateur (ex. « louer une voiture à un client »)
- [ ] Organiser le menu par rôle (tri par cartes si besoin)
- [ ] Choisir et documenter la charte graphique : couleurs, typographie, logo
- [ ] Maquettes des écrans : connexion, inscription, accueil, liste clients, détail client, formulaire client, confirmation de suppression
- [ ] Layout commun `views/layout.php` : menu **différent selon le rôle**, zone de messages, pied de page
- [ ] Page d'accueil
- [ ] Page **404** via `Flight::map('notFound', ...)`
- [ ] Une adresse (route) par écran, lien « retour » partout où c'est utile

### 1.5 Gestion des clients (CRUD) [A+B]
- [ ] **[A]** Routes : `GET /clients`, `GET /clients/@id`, `GET/POST /clients/new`, `GET/POST /clients/@id/edit`, `POST /clients/@id/delete`
- [ ] **[A]** Requêtes préparées PDO partout (jamais de concaténation SQL)
- [ ] **[A]** Validation serveur (nom, téléphone, n° de permis unique)
- [ ] **[B]** Vue liste (tableau)
- [ ] **[B]** Vue détail avec bouton « Retour à la liste »
- [ ] **[B]** Formulaire création/modification, bouton Annuler, conservation de la saisie après erreur
- [ ] **[B]** Page de confirmation avant suppression
- [ ] **[A]** Gérer l'id inexistant (404), gérer la suppression d'un client qui a des contrats

## Étape 2 : Application complète (Niveau 2)

### 2.1 Catégories, agences, véhicules [A]
- [ ] CRUD catégories
- [ ] CRUD agences
- [ ] CRUD véhicules (immatriculation unique, prix > 0, statut : disponible / loué / maintenance)
- [ ] Validation serveur de tous les formulaires

### 2.2 Contrats de location [A]
- [ ] Formulaire de création : choix du client, des dates, d'un ou plusieurs véhicules
- [ ] Calcul du nombre de jours et du total (côté serveur)
- [ ] Enregistrer contrat + lignes dans **une transaction** (`beginTransaction / commit / rollBack`)
- [ ] **Règle métier** : refuser si le véhicule est déjà loué sur une période qui chevauche
- [ ] Changement de statut du contrat (en cours → terminé / annulé), le véhicule redevient disponible
- [ ] Protection contre le **double envoi** (jeton à usage unique ou désactivation du bouton + contrôle serveur)
- [ ] Jeton **CSRF** sur tous les formulaires POST

### 2.3 Listes avancées [A+B]
- [ ] **[A]** Pagination **côté serveur** (`LIMIT / OFFSET`) avec total de pages
- [ ] **[A]** Tri par colonne avec **liste blanche** de colonnes autorisées
- [ ] **[A]** Recherche (nom, immatriculation, n° de contrat) avec `LIKE` et requête préparée
- [ ] **[A]** Filtres : agence, catégorie, statut, période
- [ ] **[B]** Tableaux avec en-têtes cliquables, champ de recherche, filtres, pagination
- [ ] **[B]** Garder les filtres et le tri dans l'URL (query string) pour les retrouver au retour
- [ ] **[B]** Message « Aucun résultat » (état liste vide)

### 2.4 Fiches détail [A+B]
- [ ] **[A]** Détail client : infos + liste de ses contrats (une requête avec `JOIN`, pas de N+1)
- [ ] **[A]** Détail véhicule : infos + historique de location
- [ ] **[A]** Détail contrat : client, véhicules, dates, total
- [ ] **[B]** Vues des trois fiches avec actions possibles selon le rôle (boutons masqués ET contrôlés serveur)

### 2.5 Tableau de bord [A+B]
- [ ] **[A]** Requêtes d'indicateurs : contrats en cours, véhicules disponibles, chiffre d'affaires du mois, taux d'occupation
- [ ] **[B]** Cartes d'indicateurs avec date de mise à jour
- [ ] **[B]** 1 graphique adapté (ex. chiffre d'affaires par mois en barres) avec une bibliothèque justifiée (Chart.js, etc.)
- [ ] **[B]** Sélecteur de période
- [ ] **[A]** Vérifier que les totaux du dashboard sont identiques à ceux des listes

### 2.6 Profil et paramètres [A+B]
- [ ] **[A]** Modifier nom et email (vérification de l'unicité)
- [ ] **[A]** Changer le mot de passe : demander l'**ancien** mot de passe, hasher le nouveau
- [ ] **[A]** Empêcher la modification du rôle depuis le profil
- [ ] **[B]** Page profil claire (informations, mot de passe, préférences au même endroit)

### 2.7 Retour utilisateur [B]
- [ ] Messages de succès et d'erreur (flash messages) après chaque action
- [ ] Messages d'erreur clairs, sans détail technique (jamais l'erreur SQL brute)
- [ ] Indicateur de chargement ou bouton désactivé pendant l'envoi
- [ ] États vides sur toutes les listes
- [ ] Ne pas signaler par la couleur seule (ajouter icône ou texte)
- [ ] Page d'erreur 500 générique et journalisation de l'erreur côté serveur

## Étape 3 : Avancé (Niveau 3, optionnel)

- [ ] **[A]** Suppression logique : colonne `deleted_at`, filtrer partout les lignes supprimées
- [ ] **[A+B]** Corbeille : liste des éléments supprimés + bouton restaurer + suppression définitive (admin)
- [ ] **[A]** Table `audit_log` : enregistrer qui a créé, modifié, supprimé quoi et quand
- [ ] **[B]** Page « Journal des actions » (admin) avec filtres
- [ ] **[A]** Historique des modifications d'un contrat
- [ ] **[A]** Mot de passe oublié par e-mail : jeton aléatoire, **date d'expiration**, usage unique
- [ ] **[A]** Secret et configuration hors du code (fichier `.env` ignoré par Git)

## Design d'interface [B, relu par A]

- [ ] Persona et parcours utilisateur documentés
- [ ] Organisation du menu justifiée
- [ ] Charte graphique (couleurs, typographie, logo, ton)
- [ ] Grille, échelle d'espacement, hiérarchie typographique définies
- [ ] Contraste de texte vérifié (valeur recommandée citée avec source)
- [ ] Taille minimale des zones tactiles (valeur citée avec source)
- [ ] Mini design system : boutons, champs, tableaux, alertes
- [ ] États des composants dessinés : normal, survol, focus, erreur, désactivé, chargement
- [ ] Maquettes réalisées avec un outil (Figma, etc.) et exportées dans `docs/`
- [ ] Test avec 2 ou 3 personnes extérieures, retours notés et pris en compte

## Note de recherche [A+B]

Pour **chaque piste**, écrire 3 à 5 lignes + au moins une source fiable. Toute valeur chiffrée doit être sourcée. Fichier : `docs/note_recherche.md`.

- [ ] Comment stocker un mot de passe en sécurité ?
- [ ] Session ou jeton : quelle différence ?
- [ ] Authentification et autorisation : quelle différence ? Où vérifier les droits ?
- [ ] Que désigne une route ? Comment traiter une adresse inexistante ?
- [ ] Pagination côté client ou côté serveur ?
- [ ] Comment trier et filtrer sans tout charger ?
- [ ] En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ?
- [ ] Où valider les données ? Comment éviter le double envoi ?
- [ ] Suppression logique ou définitive ? Que devient une donnée liée ?
- [ ] Quels indicateurs pour ce métier ? Quel graphique pour quelle donnée ?
- [ ] Quelles modifications demandent une vérification supplémentaire ?
- [ ] Quels états prévoir pour chaque écran ? Comment présenter une erreur sans détail technique ?
- [ ] Design : persona, parcours, menu, charte, grille, contraste, zone tactile, design system, états, outils de maquette, test utilisateur
- [ ] Justification de chaque choix technique (Flight, PDO, SQLite, bibliothèque de graphiques, CSS)
- [ ] Liste des points laissés ouverts ou non résolus

## Finalisation et démonstration

- [ ] Vérifier **chaque route** : accessible sans connexion ? avec un mauvais rôle ?
- [ ] Tester les cas limites : id inexistant, formulaire vide, double clic, dates incohérentes, chevauchement de location
- [ ] Vérifier qu'aucune erreur SQL ou PHP n'est visible par l'utilisateur
- [ ] Vérifier le README sur un autre PC (installation de zéro)
- [ ] Mettre à jour la section « Comptes de démonstration »
- [ ] **Répéter la démonstration** (les deux membres savent tout présenter) :
  1. S'inscrire
  2. Créer un client
  3. Créer un contrat de location
  4. Filtrer une liste
  5. Tenter une action interdite
  6. Supprimer avec confirmation
  7. Consulter le tableau de bord

## Livrables

- [ ] Dépôt Git avec ce README
- [ ] `database/schema.sql` et `database/seed.sql`
- [ ] Maquettes de l'interface (`docs/`)
- [ ] Application fonctionnelle
- [ ] Note de recherche (`docs/note_recherche.md`)

---

## 7. Pièges à éviter (rappel du cours)

- Mot de passe en clair en base · jeton sans expiration · erreur trop précise à la connexion
- Contrôle des droits uniquement côté interface · rôle envoyé par le client · route oubliée
- Accès aux données d'autrui en changeant l'id dans l'URL
- Tout charger d'un coup · tri limité à la page courante · filtres perdus au retour
- Requêtes multiples pour une seule page (N+1)
- Validation côté client seulement · double envoi · saisie perdue après erreur
- Suppression sans confirmation · données orphelines · cascade mal maîtrisée
- Dashboard avec totaux différents des listes · trop d'indicateurs
- Erreur technique affichée telle quelle · chargement sans fin · couleur seule pour signaler

---

## 8. Points ouverts / non résolus

_À compléter au fur et à mesure du projet._

- ...
