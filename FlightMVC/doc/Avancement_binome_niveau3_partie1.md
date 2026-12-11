# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | davida0207 |
| ETU 1 (numéro étudiant du membre 1) | 4037 |
| Membre 2 (user git) | Lari-it |
| ETU 2 (numéro étudiant du membre 2) | 4220 |
| Contexte choisi (gargote, papeterie, autre) | Location de vehicules |
| Nom du projet | FlightMVC |
| Adresse du dépôt Git | https://github.com/Lari-it/Projet-flight-binome.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ ] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ ] Tri, recherche et filtres fonctionnent côté serveur
- [ ] La suppression logique (`deleted_at`) fonctionne
- [ ] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 2026-12-11 |
| 2 | Vérification de l'adresse e-mail | Terminé | 2026-12-11 |
| 3 | Journal des actions sensibles | Terminé | 2026-12-11 |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 2026-12-11 | deja present |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | deja present |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 2026-12-11 | deja present (fix log path) |
| Page de saisie du nouveau mot de passe | [x] | 2026-12-11 | deja present |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | deja present |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | deja present |
| Limite du nombre de demandes par adresse ou par période | [x] | 2026-12-11 | ajoute |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes - compromis entre securite et convivialite
- Jeton stocké en clair ou haché, avec la raison : Hache (SHA256) pour eviter la fuite en cas d'acces a la base
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : Simule via fichier log (app/log/mail.log)

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

1. L'expiration limite la fenetre d'attaque si le jeton est compromis ou intercepte.
2. L'usage unique empeche la reutilisation du meme lien par un attaquant apres une reinitialisation reussie.
3. Ces deux mesures reduisent le risque de prise de controle de compte par reinitialisation malveillante.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification ( `email_verified_at`) | [x] | 2026-12-11 | ajoute a schema.sql |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | ajoute |
| Renvoi possible du lien | [x] | 2026-12-11 | ajoute |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | ajoute |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | ajoute |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | implemente (changement apres confirmation) |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

L'utilisateur peut se connecter meme si l'email n'est pas verifie, mais est redirige vers le profil avec un message d'avertissement. Toutes les fonctionnalites principales (clients, categories, agences, vehicules, locations, dashboard) sont bloquees par le middleware EmailVerifiedMiddleware. Seul le profil reste accessible pour permettre le renvoi du lien de verification. Cette approche evite de bloquer completement l'acces tout en encourageant la verification.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 2026-12-11 | deja present dans schema.sql |
| Connexions échouées enregistrées | [x] | 2026-12-11 | implemente dans AuthController |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | implemente dans ClientController, VehicleController, CategoryController, AgencyController, RentalController, TrashController |
| Changements de rôle enregistrés | [x] | 2026-12-11 | implemente dans AdminController |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | AuditController avec verification de permission 'audit' |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | implemente dans AuditController avec pagination et filtres |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | seules les actions, tables, IDs et metadonnees non sensibles sont enregistrees |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| login_failed | Permet de detecter les tentatives d'intrusion et les attaques par force brute en journalisant les echecs de connexion avec l'email et l'IP |
| soft_delete | Permet la tracabilite des suppressions logiques (clients, vehicules, categories, agences, contrats) pour savoir qui a supprime quoi et quand |
| hard_delete | Permet la tracabilite des suppressions definitives (via la corbeille) pour garantir qu'aucune suppression irreversible n'est effectuee sans trace |
| role_changed | Permet de surveiller les changements de droits d'acces qui sont des actions sensibles pouvant impacter la securite du systeme |
| restore | Permet de suivre les restaurations d'elements supprimes pour maintenir la tracabilite complete du cycle de vie des donnees |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ ] | … | … |
| Enregistrement automatique à chaque changement de statut | [ ] | … | … |
| Affichage chronologique dans le détail d'une commande | [ ] | … | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | … | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| … | … | … |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | … |
| Jeton de réinitialisation déjà utilisé | Refus | … |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | … |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | … |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Devin | Correction syntaxe dans PasswordResetController.php | Verifie le fichier | Fix du chemin du fichier de log |
| Étape 2 | Devin | Correction syntaxe dans AuthController.php | Verifie le fichier | Fix de quelques erreurs de syntaxe |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 1h | Etape 1 : Mot de passe oublie | Etape 2 : Verification email | Aucun |
| 2026-12-11 | 1h | Etape 2 : Verification email complete | Etape 3 : Journal des actions sensibles | Aucun |
| 2026-12-11 | 1h | Etape 3 : Journal des actions sensibles complete | Etape 4 : Historique des statuts | Aucun |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | davida0207 (ETU 4037) |
| Membre 2 (ETU 2) | Lari-it (ETU 4220) |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
