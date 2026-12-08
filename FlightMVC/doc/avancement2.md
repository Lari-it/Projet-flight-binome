# TODO avancement niveau 2

Repartition : **A** = davida0207 (ETU 4037) · **B** = Lari-it (ETU 4220)

> Basé sur l'etat reel du code verifie le 2026-12-08. Ce qui est deja implemente n'est pas reliste ; ce todo ne contient que le travail restant.
> Travail sequentiel : le bloc A est termine avant de passer au bloc B (sauf mention contraire).

---

# BLOC A — davida0207 (ETU 4037)

## A1. Correctifs backend

- [ ] A1.1 Corbeille : remplacer les liens GET par des formulaires POST + `csrf_field()` dans `app/controllers/TrashController.php` (restore/purge)
- [ ] A1.2 Ajouter l'attribut `data-search` sur les champs `name="q"` des formulaires de filtre (attendu par `public/assets/js/app.js`)

## A2. Listes : finition (etape 3)

- [ ] A2.1 Message "aucun resultat" explicite sur toutes les listes (clients, vehicules, contrats, categories, agences)
- [ ] A2.2 Test avec beaucoup de lignes : generer des donnees de test et mesurer le temps de reponse
- [ ] A2.3 Cote `/rentals` et `/clients` : conserver les filtres actifs dans les URLs de tri

## A3. Formulaires : erreurs par champ (etape 4)

- [ ] A3.1 Affichage des erreurs **pres de chaque champ** : passer `$errors` associes par champ aux vues au lieu du `flash('error', implode(...))` global — clients, vehicules, categories, agences, contrats, profil
- [ ] A3.2 Verifier que la validation serveur est au moins aussi stricte que le HTML5
- [ ] A3.3 Tester le double envoi reel (double-clic rapide, F5 apres POST) sur chaque formulaire

## A4. Tableau de bord (etape 6)

- [ ] A4.1 Ajouter un vrai graphique (Chart.js via CDN ou SVG maison) sur `monthly_series` dans `DashboardController.php` — remplacer le dump JSON
- [ ] A4.2 Verifier que les totaux du dashboard sont identiques a ceux des listes

## A5. Navigation et retour utilisateur (etape 8)

- [ ] A5.1 Fil d'Ariane sur les ecrans de detail et de formulaire (partial `views/partials/breadcrumb.php`)
- [ ] A5.2 Verifier : etat "liste vide" avec consigne, messages flash avec icone + texte (pas la couleur seule), aucune trace technique affichee, indicateur de chargement au submit
- [ ] A5.3 Tester chaque ecran : retour navigateur, F5, double-clic — lister les regressions

## A6. Finalisation technique (etape 10)

- [ ] A6.1 Depot Git propre, historique de commits lisible ; `README` a jour (installation, lancement, comptes de demo) ; `schema.sql` / `seed.sql` verifies
- [ ] A6.2 Maquettes et charte ajoutees au depot (`docs/maquettes/` existe deja)

## A7. Documentation du suivi (part A)

- [ ] A7.1 Sections backend du suivi : justification modelisation (cles etrangeres, contraintes prix/stock), explication total commande en 3 lignes, test regle des droits, test filtres, regle donnees liees, requete SQL du dashboard
- [ ] A7.2 Journal de seance : remplir les lignes concernant le bloc A

---

# BLOC B — Lari-it (ETU 4220)

## B1. Correctifs frontend / vues

- [ ] B1.1 Tri cliquable : en-tetes triables sur `/rentals` (`RentalController.php`) et `/clients` (`ClientController.php`), filtres actifs conserves dans les URLs — comme deja fait sur `/vehicles`
- [ ] B1.2 Verifier que le debounce de recherche fonctionne visuellement sur toutes les listes (apres A1.2)

## B2. Listes : verification croisee (etape 3)

- [ ] B2.1 Verifier que tri + filtres + pagination fonctionnent ensemble sur les 4 listes principales
- [ ] B2.2 Relire le code de A (requetes, `paginate()`) et verifier la coherence

## B3. Formulaires : verification croisee (etape 4)

- [ ] B3.1 Tableau des regles de validation de chaque formulaire (a integrer au suivi)
- [ ] B3.2 Relire les vues formulaires modifiees par A (erreurs par champ) et verifier l'affichage

## B4. Tableau de bord : verification croisee (etape 6)

- [ ] B4.1 Verifier que les totaux du dashboard sont identiques a ceux des listes

## B5. Design finalise (etape 9)

- [ ] B5.1 Charte d'une page : logo, couleur principale, couleur d'accent, ton des messages — documentee
- [ ] B5.2 Verifier le contraste du texte avec un outil (noter la valeur mesuree)
- [ ] B5.3 Test affichage telephone
- [ ] B5.4 Parcours "prendre un contrat" teste auprès d'au moins une personne exterieure au binome (noter les remarques et corrections apportees)

## B6. Finalisation et demo (etape 10)

- [ ] B6.1 Scenario de demonstration complet sans erreur (les 8 points de l'enonce)
- [ ] B6.2 Note de recherche complete avec sources (`docs/note_recherche.md`)
- [ ] B6.3 Verification finale du README sur un autre poste (installation de zero)

## B7. Documentation du suivi (part B + commun)

- [ ] B7.1 Sections frontend/design du suivi : chemin d'un filtre (page -> SQL), resultat test de volume, tableau des regles de validation, type de graphique justifie, resultat test profil (role non modifiable), ecrans testes retour/F5
- [ ] B7.2 **[A+B]** Remplir ensemble `doc/Flightphp-Avancement-20261208.md` : cases cochees, dates, "Realise par", tableau "Usage de l'IA", exemple de reponse IA fausse/inadaptee, notion comprise grace a l'IA, repartition globale, bilan du binome

---

## Ordre conseille

1. **Bloc A** en entier (A1 a A7)
2. **Bloc B** en entier (B1 a B7)
3. Session commune finale : remplir le suivi a deux + scenario de demo

> Point critique : le document de suivi est quasi vide — prevoir une vraie session rien que pour le remplir a deux, en verifiant chaque case dans le code.
