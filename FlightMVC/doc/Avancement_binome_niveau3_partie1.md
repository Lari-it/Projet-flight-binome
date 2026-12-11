# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | … |
| ETU 1 (numéro étudiant du membre 1) | … |
| Membre 2 (user git) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | … |
| Nom du projet | … |
| Adresse du dépôt Git | … |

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
| Page de demande de réinitialisation | [x] | 2026-12-11 | déjà présent |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | déjà présent |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 2026-12-11 | déjà présent (fix log path) |
| Page de saisie du nouveau mot de passe | [x] | 2026-12-11 | déjà présent |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | déjà présent |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | déjà présent |
| Limite du nombre de demandes par adresse ou par période | [x] | 2026-12-11 | ajouté |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes - compromis entre sécurité et convivialité
- Jeton stocké en clair ou haché, avec la raison : Haché (SHA256) pour éviter la fuite en cas d'accès à la base
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : Simulé via fichier log (app/log/mail.log)

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

1. L'expiration limite la fenêtre d'attaque si le jeton est compromis ou intercepté.
2. L'usage unique empêche la réutilisation du même lien par un attaquant après une réinitialisation réussie.
3. Ces deux mesures réduisent le risque de prise de contrôle de compte par réinitialisation malveillante.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification ( `email_verified_at`) | [x] | 2026-12-11 | ajouté à schema.sql |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | ajouté |
| Renvoi possible du lien | [x] | 2026-12-11 | ajouté |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | ajouté |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | ajouté |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | implémenté (changement après confirmation) |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

L'utilisateur peut se connecter même si l'email n'est pas vérifié, mais est redirigé vers le profil avec un message d'avertissement. Toutes les fonctionnalités principales (clients, catégories, agences, véhicules, locations, dashboard) sont bloquées par le middleware EmailVerifiedMiddleware. Seul le profil reste accessible pour permettre le renvoi du lien de vérification. Cette approche évite de bloquer complètement l'accès tout en encourageant la vérification.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 2026-12-11 | déjà présent dans schema.sql |
| Connexions échouées enregistrées | [x] | 2026-12-11 | implémenté dans AuthController |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | implémenté dans ClientController, VehicleController, CategoryController, AgencyController, RentalController, TrashController |
| Changements de rôle enregistrés | [x] | 2026-12-11 | implémenté dans AdminController |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | AuditController avec vérification de permission 'audit' |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | implémenté dans AuditController avec pagination et filtres |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | seules les actions, tables, IDs et métadonnées non sensibles sont enregistrées |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| login_failed | Permet de détecter les tentatives d'intrusion et les attaques par force brute en journalisant les échecs de connexion avec l'email et l'IP |
| soft_delete | Permet la traçabilité des suppressions logiques (clients, véhicules, catégories, agences, contrats) pour savoir qui a supprimé quoi et quand |
| hard_delete | Permet la traçabilité des suppressions définitives (via la corbeille) pour garantir qu'aucune suppression irréversible n'est effectuée sans trace |
| role_changed | Permet de surveiller les changements de droits d'accès qui sont des actions sensibles pouvant impacter la sécurité du système |
| restore | Permet de suivre les restaurations d'éléments supprimés pour maintenir la traçabilité complète du cycle de vie des données |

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
| Jeton de réinitialisation déjà utilisé | Refusé | … |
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
| Étape 1.1 | Devin | Fix du chemin du fichier de log pour password reset | Vérifié que le chemin ../log existe et non ../storage/logs | Fix du chemin dans PasswordResetController.php, création du fichier mail.log |
| Étape 1.2 | Devin | Ajout du rate limiting pour les demandes de réinitialisation | Vérifié la table password_reset et adapté la logique sans created_at | Ajout de checkRateLimit() avec limite de 3 demandes/heure par email |
| Étape 2.1 | Devin | Ajout du champ email_verified_at dans la table user | Vérifié la structure de la table user dans schema.sql | Ajout du champ email_verified_at TEXT nullable dans la table user |
| Étape 2.2 | Devin | Ajout des méthodes de vérification d'email dans le modèle User | Vérifié les méthodes existantes et ajouté les nouvelles méthodes | Ajout de markEmailAsVerified(), isEmailVerified(), findByVerificationToken(), updateEmail() et table email_verification |
| Étape 2.3 | Devin | Génération et envoi du lien de vérification à l'inscription | Vérifié le AuthController et ajouté la méthode createEmailVerificationToken() | Ajout de la génération de jeton et envoi via log lors de l'inscription |
| Étape 2.4 | Devin | Création du controller et routes pour la vérification d'email | Créé EmailVerificationController avec verify() et resend(), ajouté les routes | Ajout de /verify-email/@token et /resend-verification avec rate limiting pour le renvoi |
| Étape 2.5 | Devin | Ajout du bouton de renvoi dans la page de profil | Modifié ProfileController pour afficher le statut de vérification et le bouton de renvoi | Affichage du statut de vérification avec bouton pour renvoyer si non vérifié |
| Étape 2.6 | Devin | Ajout du middleware EmailVerifiedMiddleware et vérification lors de la connexion | Créé EmailVerifiedMiddleware et ajouté aux routes principales, modifié AuthController pour vérifier l'email | Bloque l'accès aux fonctionnalités principales si email non vérifié, redirige vers profil |
| Étape 2.7 | Devin | Gestion du changement d'adresse avec vérification avant remplacement | Ajout de la table email_change_request et méthode createEmailChangeToken() | Le changement d'email nécessite une vérification de la nouvelle adresse, l'ancienne reste active jusqu'à confirmation |
| Étape 3.1 | Devin | Ajout du logging des suppressions dans les contrôleurs | Vérifié que la table audit_log et le modèle AuditLog existent déjà | Ajout de $auditLog dans ClientController, VehicleController, CategoryController, AgencyController, RentalController, TrashController avec appel à logDelete() pour soft/hard deletes et log() pour restore |
| Étape 3.2 | Devin | Ajout de la route /admin/journal pour le journal d'audit | Vérifié que /admin/audit existe déjà via AuditController | Ajout de la route /admin/journal qui pointe vers le même AuditController::index() |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 1h | Étape 1 : Mot de passe oublié | Étape 2 : Vérification email | Aucun |
| 2026-12-11 | 1h | Étape 2 : Vérification email complète | Étape 3 : Journal des actions sensibles | Aucun |
| 2026-12-11 | 1h | Étape 3 : Journal des actions sensibles complète | Étape 4 : Historique des statuts | Aucun |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
