# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | davida0207 |
| ETU 1 (numéro étudiant du membre 1) | 4037 |
| Membre 2 (nom, prénom) | Lari-it |
| ETU 2 (numéro étudiant du membre 2) | 4220 |
| Contexte choisi (gargote, papeterie, autre) | Location de vehicules |
| Nom du projet | FlightMVC |
| Adresse du dépôt Git | https://github.com/Lari-it/Projet-flight-binome.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [ ] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [ ] Vérification de l'adresse e-mail fonctionnelle
- [ ] Journal des actions sensibles consultable par l'administrateur
- [ ] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 2026-12-11 |
| 2 | Alertes du tableau de bord | Terminé | 2026-12-11 |
| 3 | Préférences de l'utilisateur | Terminé | 2026-12-11 |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 2026-12-11 | ajoute categories et agences dans TrashController |
| Restauration d'un élément | [x] | 2026-12-11 | ajoute category et agency dans restore |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 2026-12-11 | ajoute category et agency dans purge |
| Restauration et suppression définitive écrites dans le journal | [x] | 2026-12-11 | deja present dans TrashController |
| Règle appliquée aux données liées lors d'une restauration | [x] | 2026-12-11 | verification vehicules lies pour category et agency |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Un client restaure ses contrats (rentals) uniquement si le client n'a pas ete supprime. Une categorie ou une agence ne peut pas etre restauree si des vehicules y sont encore lies (contrainte RESTRICT dans schema.sql). Cette regle evite les incoherences de donnees et les violations de cles etrangeres.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non, la corbeille ne doit pas etre videe automatiquement. L'administrateur doit controler manuellement la suppression definitive pour eviter toute perte accidentelle de donnees. Les elements peuvent etre gardes indefiniment tant qu'ils ne genent pas les performances de la base.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 2026-12-11 | ajoute colonne stock_threshold dans category |
| Alerte de commandes en retard | [x] | 2026-12-11 | deja present dans DashboardModel |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 2026-12-11 | ajoute icônes ⚠️ et 📦 dans DashboardController |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 2026-12-11 | ajoute liens vers rentals et vehicles filtres |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-11 | requete SQL dans DashboardModel |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : Seuil propre a chaque categorie (colonne stock_threshold dans table category, defaut 3)
- Critère d'une commande en retard : Contrat avec status = ongoing et end_date < date du jour

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT c.id as category_id, c.label as category_label, c.stock_threshold,
       COUNT(v.id) as available_count
FROM category c
LEFT JOIN vehicle v ON v.category_id = c.id AND v.status = 'available' AND v.deleted_at IS NULL
WHERE c.deleted_at IS NULL
GROUP BY c.id
HAVING available_count < c.stock_threshold OR (c.stock_threshold > 0 AND available_count = 0)
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 2026-12-11 | ajoute table user_preference dans schema.sql |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 2026-12-11 | ajoute fichiers lang/fr.php et lang/en.php |
| Activation et désactivation des notifications | [x] | 2026-12-11 | ajoute checkbox dans PreferenceController |
| Préférences enregistrées côté serveur | [x] | 2026-12-11 | ajoute PreferenceController avec update |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 2026-12-11 | stockees en base dans table user_preference |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Fichiers de langue PHP (app/utils/lang/fr.php et app/utils/lang/en.php) avec tableau associatif. Cette approche est simple, legere et facile a maintenir. La fonction __() dans helpers.php charge automatiquement le fichier selon la langue de l'utilisateur stockee en base.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | … | … |
| Saisie du formulaire conservée après l'échec | [ ] | … | … |
| Bouton pour réessayer | [ ] | … | … |
| Détection de l'état en ligne ou hors ligne | [ ] | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

…

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Etape 1.1 | Devin | Ajout categories et agences dans TrashController | Verifie le fichier | Ajout des requetes et affichage |
| Etape 1.2 | Devin | Restauration et suppression des categories/agences | Verifie le fichier | Ajout des verifications de dependances |
| Etape 2.1 | Devin | Alerte de stock bas avec seuil | Verifie schema.sql et DashboardModel | Ajout colonne stock_threshold et requete SQL |
| Etape 2.2 | Devin | Affichage alertes avec icones et liens | Verifie DashboardController | Ajout icones et liens filtres |
| Etape 3.1 | Devin | Table des preferences et controller | Verifie schema.sql et PreferenceController | Ajout table user_preference et PreferenceController |
| Etape 3.2 | Devin | Systeme de traduction et integration | Verifie fichiers lang et helpers | Ajout fichiers lang/fr.php, lang/en.php et helpers.php |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | 30 min | Etape 1 : Corbeille et restauration complete | Etape 2 : Alertes du tableau de bord | Aucun |
| 2026-12-11 | 30 min | Etape 2 : Alertes du tableau de bord complete | Etape 3 : Preferences de l'utilisateur | Aucun |
| 2026-12-11 | 30 min | Etape 3 : Preferences de l'utilisateur complete | Etape 4 : Gestion de la perte de connexion | Aucun |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | davida0207 (ETU 4037) |
| Membre 2 (ETU 2) | Lari-it (ETU 4220) |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
