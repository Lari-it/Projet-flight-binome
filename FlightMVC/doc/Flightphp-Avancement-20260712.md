**Suivi d'avancement du binôme**  
*Fichier à remplir au fil du projet et à rendre au format Markdown.*  
  
*Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.*  
**Identité du binôme**  
  
|  |  |  
| - | - |  
| **Champ** |  **Valeur** |  
| Membre 1 (nom, prénom) |  davida0207 |  
| ETU 1 (numéro étudiant du membre 1) |  4037 |  
| Membre 2 (nom, prénom) |  Lari-it |  
| ETU 2 (numéro étudiant du membre 2) |  4220 |  
| Contexte choisi (gargote, papeterie, autre) |  location |  
| Nom du projet |  Gestion de location voiture |  
| Adresse du dépôt Git |  https://github.com/Lari-it/Projet-flight-binome.git |  
  
  
**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`  
  
---  
**Vue d'ensemble**  
  
|  |  |  |  |  
| - | - | - | - |  
| **#** |  **Étape** |  **Statut** |  **Date de fin** |  
| 1 |  Organisation du binôme |  terminé |  07/12/2026 |  
| 2 |  Environnement installé |  terminé |  07/12/2026 |  
| 3 |  Premier « Hello » avec Flight |  terminé |  07/12/2026 |  
| 4 |  Cahier des charges lu et note de recherche commencée |  terminé |  07/12/2026 |  
| 5 |  Modèle de données et base SQLite |  terminé |  07/12/2026 |  
| 6 |  Première entité de bout en bout (clients) |  terminé |  07/12/2026 |  
| 7 |  Authentification et rôles |  terminé |  07/12/2026 |  
| 8 |  Maquettes et retours visuels |  terminé |  08/12/2026 |  
| 9 |  Jalon de fin de séance |  en cours |  … |  

> Le projet continue au-dela de l'etape 9 : CRUD complet (clients, vehicules, categories, agences, locations), tableau de bord, corbeille, journal d'audit et reinitialisation de mot de passe sont deja implementes (voir `app/routes.php`).
  
---  
**Étape 1 : Organisation du binôme**  
- [x] Contexte et nom du projet choisis (application de gestion de location de voitures, contexte « location »)  
- [x] Depot Git partage cree, les deux membres y ont acces  
- [x] `.gitignore` en place (au minimum `vendor/`)  
- [] Regles de travail ecrites (branches, messages de commit)  
**Répartition du travail pour cette étape :** ETU 1 et ETU 2 (initialisation conjointe du depot et du squelette)  
**Difficultés rencontrées :** aucune bloquante ; organisation du depot et repartition des roles (base de donnees / interface) definies dans `Todo_list.md`  
  
---  
**Étape 2 : Environnement**  
- [x] PHP installe (version : 8.3.6)  
- [x] Composer installe (utilise pour `flightphp/core` v3.17.2 et `flightphp/runway` v1.1.2 ; dependances figees dans `composer.lock`)  
- [x] Extension `pdo_sqlite` presente (verifiee avec `php -m`)  
- [x] Environnement identique ou comparable chez les deux membres  
**Difficultés rencontrées et solutions trouvées :** installation de `sqlite3` en CLI via `apt` pour pouvoir executer `schema.sql` et `seed.sql` directement ; le squelette FlightPHP a ete genere via `composer create-project flightphp/skeleton`  
  
---  
**Étape 3 : Premier « Hello » avec Flight**  
- [x] FlightPHP installe (`flightphp/core` v3.17.2, squelette « robuste » avec dossier `app/`)  
- [x] Une premiere route repond dans le navigateur (`/`, `/hello-world/@name`)  
- [x] Choix de depart : squelette (version robuste, structure `app/` : controllers, models, middlewares, views)  
- [x] Le role de chaque dossier ou fichier principal est compris  
**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**  
Le navigateur envoie une requete HTTP a `public/index.php` qui charge `app/bootstrap.php` (autoload Composer, session, connexion PDO SQLite). puis flight  comapre l'URL a `app/routes.php`, appelle la methode du controleur concerne, qui interroge la base via un modele et produit du HTML affiche dans `app/views/layout.php`.  
  
---  
**Étape 4 : Cahier des charges et note de recherche**  
- [x] Cahier des charges lu par les deux membres (`doc/Cahier_des_charges_application.pdf`, `doc/Besoins_fondamentaux_application.pdf`)  
- [x] Roles et droits de chaque role definis (tableau ci-dessous et matrice `can()` dans `app/helpers/functions.php`)  
- [x] Reponses aux pistes de recherche commencees  
**Droits par rôle :**  
  
|  |  |  |  |  |  
| - | - | - | - | - |  
| **Action** |  **Visiteur** |  **Utilisateur** |  **Gestionnaire** |  **Administrateur** |  
| Voir accueil / connexion / inscription |  [x] |  [x] |  [x] |  [x] |  
| Voir la liste des clients, vehicules, categories, agences |  [ ] |  [x] |  [x] |  [x] |  
| Creer / modifier un client |  [ ] |  [x] |  [x] |  [x] |  
| Supprimer un client |  [ ] |  [ ] |  [x] |  [x] |  
| CRUD vehicules, categories, agences |  [ ] |  [ ] |  [x] |  [x] |  
| Creer / modifier / supprimer des locations |  [ ] |  [x] (ses contrats) |  [x] |  [x] |  
| Voir le tableau de bord |  [ ] |  [ ] |  [x] |  [x] |  
| Gerer les comptes, roles, corbeille, journal d'audit |  [ ] |  [ ] |  [ ] |  [x] |  
  
> Implementeee dans la matrice de permissions `can()` de `app/helpers/functions.php` et verifie cote serveur dans chaque controleur.
  
**Pistes de recherche traitées :**  
  
|  |  |  |  
| - | - | - |  
| **Piste** |  **Réponse en 3 à 5 lignes** |  **Source consultée** |  
| Choix du framework et du squelette |  FlightPHP (flightphp/core v3) retenu : micro-framework PHP leger, routage simple, sans ORM obligatoire. Le squelette « robuste » fournit deja la structure `app/` (controllers, models, middlewares, views) adaptee a un projet de binome. |  Documentation FlightPHP (docs.flightphp.com), README du squelette |  
| Stockage des mots de passe et sessions |  Mots de passe haches avec `password_hash()`  et verifies par `password_verify()`. Sessions PHP natives securisees (cookie `HttpOnly`, `SameSite=Lax`, regeneration d'ID a la connexion). |  Cahier des charges, documentation PHP |  
| Suppression des donnees |  Suppression logique retenue pour `customer`, `vehicle` et `rental` via la colonne `deleted_at` ; les suppressions sont restaurables depuis la corbeille (`TrashController`). |  Cahier des charges, `database/schema.sql` |  
| Gestion des droits |  Trois roles (`user`, `manager`, `admin`) stockes en base avec contrainte `CHECK`. Les droits sont verifies cote serveur via la matrice `can()` ; jamais seulement cote client. |  Cahier des charges, `app/helpers/functions.php` |  
  
  
---  
**Étape 5 : Modèle de données et base SQLite**  
- [x] Attributs, types, cles et contraintes definis pour chaque entite  
- [ ] Schema du modele dessine (image ou fichier ajoute au depot) — *non encore ajoute dans `docs/` ; `schema.sql` sert actuellement de reference*  
- [x] Fichier `schema.sql` ecrit   
- [x] Fichier `seed.sql` avec des donnees de demonstration :comptes, categories, agences, vehicules, clients, locations
- [x] Base SQLite creee a partir des scripts (`database/app.db`, via `database/install.php`)  
- [x] Connexion PDO fonctionnelle (`Flight::set('db', $pdo)` dans `app/bootstrap.php`, `ERRMODE_EXCEPTION`, `PRAGMA foreign_keys = ON`)  
**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**  
- `user` : id, nom, email UNIQUE, password_hash, role (`CHECK` user/manager/admin), is_active  
- `customer` : nom, prenom, telephone, email, numero de permis UNIQUE, `deleted_at` (suppression logique)  
- `category` : libelle UNIQUE, description  
- `agency` : nom, ville, adresse, telephone  
- `vehicle` : immatriculation UNIQUE, marque, modele, annee (`CHECK` 1990-2100), prix journalier (`CHECK` > 0), statut (`CHECK` available/rented/maintenance), FK vers `category` et `agency` en `ON DELETE RESTRICT`, `deleted_at`  
- `rental` : FK client et utilisateur, dates (`CHECK` fin >= debut), statut, total, `deleted_at`  
- `rental_line` : lignes de contrat (vehicule, jours, prix applique), `ON DELETE CASCADE` depuis `rental`  
- `audit_log` : journal des actions (avance)  
- `password_reset` : jetons de reinitialisation haches avec expiration  
**Difficultés rencontrées :** generation des hash de mots de passe de demonstration, resolue par le script `database/make_seed_hash.php`  
  
---  
**Étape 6 : Première entité de bout en bout (clients)**  
  
|  |  |  |  |  
| - | - | - | - |  
| **Fonction** |  **Fait** |  **Date** |  **Réalisé par (ETU 1, ETU 2 ou les deux)** |  
| Liste |  [x] |  07/12/2026 |  ETU 1 |  
| Pagination |  [x] |  07/12/2026 |  ETU 1 |  
| Détail |  [x] |  07/12/2026 |  ETU 1 |  
| Page 404 pour un identifiant inexistant |  [x] |  07/12/2026 |  ETU 1 |  
| Formulaire de création avec validation côté serveur |  [x] |  07/12/2026 |  ETU 1 |  
| Modification |  [x] |  07/12/2026 |  ETU 1 |  
| Suppression avec confirmation |  [x] |  07/12/2026 |  ETU 1 |  

> La liste inclut aussi la recherche (`?q=`) et le tri (`?sort=&dir=`). La suppression est logique et refusee si le client a des contrats.
  
**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**  
Routes dans `app/routes.php` qui deleguent a `ClientController` ; acces aux donnees via le modele `Customer` (requetes preparees PDO). Validation cote serveur dans le controleur (champs obligatoires, formats,  erreurs renvoyees par `flash()` avec remise des anciennes valeurs (`old()`), protection POST (csrf) echappement HTML systematique via `e()`, journalisation des erreurs via `log_error()`.  
  
---  
**Étape 7 : Authentification et rôles**  
  
|  |  |  |  |  
| - | - | - | - |  
| **Fonction** |  **Fait** |  **Date** |  **Réalisé par (ETU 1, ETU 2 ou les deux)** |  
| Inscription |  [x] |  07/12/2026 |  ETU 1 |  
| Connexion avec mot de passe haché |  [x] |  07/12/2026 |  ETU 1 |  
| Déconnexion |  [x] |  07/12/2026 |  ETU 1 |  
| Protection des pages selon le rôle |  [x] |  07/12/2026 |  ETU 1 |  
| Contrôle des droits sur chaque route |  [x] |  07/12/2026 |  ETU 1 |  
  
**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**  
Test de l'URL `/clients/@id` avec un identifiant arbitraire : les requetes preparees PDO empechent l'injection SQL et un identifiant inexistant renvoie la page 404. Un utilisateur non connecte est redirige vers `/login` (`AuthMiddleware`), si un utilisateur connecte sans le droit ,recoit une page 403 (`can()` + `RoleMiddleware`). Protections supplementaires en place : jeton CSRF sur les formulaires, limitation de tentatives de connexion (5 essais / 10 min), `session_regenerate_id()` a la connexion, mots de passe haches bcrypt, en-tetes de securite (`SecurityHeadersMiddleware`).  
  
---  
**Étape 8 : Maquettes et retours visuels**  
- [x] Croquis ou maquettes des ecrans principaux ajoutes au depot (`docs/maquettes/` : accueil, connexion, dashboard, liste-clients)  
- [x] Messages de succes et d'erreur presents (flash messages dans `app/views/layout.php`)  
- [x] Etat « liste vide » present (ex. « Aucun contrat. » dans la fiche client)  
- [ ] Indicateur de chargement ou retour apres une action — *les actions POST redirigent avec message flash ; pas d'indicateur de chargement dedie*  
**Décisions de design prises (couleurs, polices, composants) :**  
Maquettes HTML statiques dans `docs/maquettes/` ; interface sobre en HTML + CSS (`public/assets/css/app.css`), vues PHP avec gabarit commun `app/views/layout.php` (menu, messages flash, pied de page) ; formulaires avec `old()` pour conserver les saisies apres erreur.  
  
---  
**Étape 9 : Jalon de fin de séance**  
- [x] Depot Git propre, avec un historique de commits lisible  
- [ ] `README` expliquant comment installer et lancer le projet — *le README actuel est encore celui du squelette FlightPHP ; la procedure d'installation est documentee dans `Todo_list.md` section 2*  
- [x] Base SQLite creee par script (`schema.sql` + `seed.sql`)  
- [x] Liste des clients affichee depuis la base  
**Adresse du dernier commit :** fcc606a (`design suite et test des fonctionnalites`, 07/12/2026)  
  
---  
**Journal de séance**  
Une ligne par séance de travail.  
  
|  |  |  |  |  |  
| - | - | - | - | - |  
| **Date** |  **Durée** |  **Réalisé** |  **Reste à faire** |  **Blocages** |  
| 07/12/2026 |  journee |  Initialisation du squelette FlightPHP, modele de donnees (`schema.sql`, `seed.sql`, `app.db`), auth + roles, CRUD clients complet, debut des autres modules |  CRUD vehicules/agences/categories/locations, dashboard, maquettes, README projet |  aucun |  
| 08/12/2026 |  en cours |  Finalisation du back (locations, corbeille, audit, reset mot de passe), design des pages, tests des fonctionnalites |  README projet, schema de donnees dessine, relecture croisee et presentation |  aucun |  
  
  
---  
**Répartition globale du travail**  
  
|  |  |  
| - | - |  
| **Membre** |  **Principales contributions** |  
| Membre 1 (davida0207, ETU004037) |  Socle technique : squelette, base SQLite, modeles, controleurs, authentification, droits, CRUD, back-office complet |  
| Membre 2 (Lari-it, ETU004220) |   les fronts et la validation |  

  
---  
**Bilan du binôme**  
**Points réussis :** 
mise en place complete d'une application MVC fonctionnelle (PHP/Flight/SQLite) 
avec authentification, 
3 roles et droits verifies cote serveur,CRUD sur toutes les entites metier, suppression logique avec corbeille, journal d'audit et maquettes validees.  
**Difficultés principales du projet :** organisation d'un code assez volumineux  (plusieurs controleurs), 
gestion des droits par role,
le bugs a debugger
**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
routage GET/POST avec parametres dans l'URL, recuperation des donnees de formulaire via `$_POST`/`$_GET`, 
sessions PHP, 
requetes SQL preparees via PDO, 
separation route -> controleur -> modele -> vue.  

