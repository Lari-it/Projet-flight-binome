# Design System Material 3 - Car Rental

> Documentation du design system pour l'application de location de véhicules
> Projet FlightMVC - ITUniversity - Décembre 2026

---

## 1. Personas

### Persona 1 : Agent de comptoir pressé
- **Nom** : Jean Marc
- **Rôle** : Employé de l'agence
- **Objectifs** : Enregistrer rapidement un nouveau client, créer un contrat de location en moins de 5 minutes, consulter l'historique d'un véhicule
- **Frustrations** : Formulaires trop longs, navigation confuse, erreurs lors de la création de contrat (chevauchement de dates), système lent
- **Contexte d'utilisation** : Bureau d'accueil, client en attente, téléphone qui sonne, besoin d'efficacité

### Persona 2 : Gestionnaire qui suit l'activité
- **Nom** : Marie Lanto
- **Rôle** : Manager de l'agence
- **Objectifs** : Consulter le tableau de bord pour suivre l'activité, analyser le chiffre d'affaires, identifier les véhicules en maintenance, gérer les comptes utilisateurs
- **Frustrations** : Données incohérentes, absence de vue d'ensemble, difficulté à identifier les problèmes (stock bas, contrats en retard)
- **Contexte d'utilisation** : Bureau, analyse quotidienne ou hebdomadaire, prise de décision

---

## 2. Parcours utilisateur : "Louer une voiture à un client"

### Étape 1 : Recherche de véhicule
- **Écran** : Liste des véhicules
- **Action** : L'agent filtre par agence, catégorie, statut
- **Point de friction potentiel** : Filtres non combinables, absence de tri par disponibilité

### Étape 2 : Création du client (si nouveau)
- **Écran** : Formulaire de création de client
- **Action** : Saisie des informations du client (nom, prénom, téléphone, email, n° de permis)
- **Point de friction potentiel** : Validation trop stricte, doublon de n° de permis non détecté

### Étape 3 : Création du contrat
- **Écran** : Formulaire de création de contrat
- **Action** : Sélection du client, dates de début/fin, ajout des véhicules
- **Point de friction potentiel** : Message d'erreur de chevauchement non clair, calcul du total non visible en temps réel

### Étape 4 : Confirmation
- **Écran** : Détail du contrat créé
- **Action** : Vérification des informations, impression du contrat
- **Point de friction potentiel** : Absence de bouton d'impression, informations non regroupées

---

## 3. Organisation du menu par rôle

### Visiteur (non connecté)
- Accueil
- Connexion
- Inscription

### User (employé)
- Accueil
- Clients (liste, détail, création, modification)
- Véhicules (liste, détail)
- Contrats (liste, détail, création, modification de ses propres contrats)
- Profil

### Manager
- Tout ce que User voit, plus :
- Véhicules (création, modification, suppression)
- Catégories (CRUD)
- Agences (CRUD)
- Contrats (modification de tous les contrats, clôture, annulation, suppression)
- Tableau de bord

### Admin
- Tout ce que Manager voit, plus :
- Administration (gestion des comptes utilisateurs, rôles)
- Corbeille (restauration, suppression définitive)
- Journal d'audit

**Justification** : L'organisation suit le principe du moindre privilège. Les visiteurs ne voient que les pages publiques. Les employés ont accès aux fonctionnalités opérationnelles de base. Les managers peuvent gérer le catalogue et suivre l'activité. L'admin a un accès complet pour la maintenance et l'audit.

---

## 4. Charte graphique Material Design 3

L'interface reprend les rôles de couleur, l'échelle typographique, les surfaces tonales, les formes et les états des composants Material Design 3. La feuille de style est personnalisée et n'ajoute pas de dépendance CSS externe.

### Rôles de couleur

| Rôle | Valeur | Utilisation |
|---|---|---|
| Primary | `#006874` | Actions principales, liens et éléments actifs |
| On primary | `#ffffff` | Texte et icônes sur une action principale |
| Primary container | `#a1efff` | Surfaces de sélection et illustrations |
| On primary container | `#001f24` | Contenu sur le conteneur primary |
| Secondary | `#4a6267` | Actions et repères secondaires |
| Secondary container | `#cde7ec` | Navigation active et états sélectionnés |
| Background / surface | `#f7f9fa` | Fond global de l'application |
| Surface container | `#eceeef` | Surfaces de tableau, navigation et contenus groupés |
| On surface | `#191c1d` | Texte principal |
| On surface variant | `#40484a` | Texte secondaire et libellés |
| Outline | `#70787a` | Contours des champs |
| Outline variant | `#c0c8ca` | Séparateurs et contours discrets |
| Error | `#ba1a1a` | Erreurs et actions destructives |

Les couleurs d'état sont définies par les rôles `--md-sys-color-success`, `--md-sys-color-warning` et `--md-sys-color-info`. Le mode de contraste renforcé remplace les rôles de surface et de contenu sans changer la structure de l'interface.

### Typographie
- **Famille** : Roboto, puis polices système sans sérif (aucune requête de police externe)
- **Display / titre principal** : 36px
- **Titre de section** : 32px
- **Sous-titre** : 28px
- **Titre compact** : 24px
- **Corps** : 16px
- **Libellé** : 14px
- **Légende** : 12px
- **Graisses** : 400 (normal), 500 (moyen), 700 (fort)

### Logo
- **Type** : SVG personnalisé (voiture stylisée)
- **Couleur** : Primary et primary-container
- **Style** : Icône simple, sans dégradé ni effet lumineux

### Ton éditorial
- **Langue** : Français
- **Tone** : Professionnel, accessible, direct
- **Style** : Phrases courtes, verbes d'action, clarté avant tout

---

## 5. Grille et échelle d'espacement

### Échelle d'espacement (4px base)
- `--space-1` : 4px
- `--space-2` : 8px
- `--space-3` : 12px
- `--space-4` : 16px
- `--space-5` : 20px
- `--space-6` : 24px
- `--space-8` : 32px
- `--space-10` : 40px
- `--space-12` : 48px
- `--space-16` : 64px
- `--space-20` : 80px

### Grille de layout
- **Largeur max container** : 1400px
- **Colonnes** : 12 (utilise CSS Grid)
- **Gouttière** : `--space-8` (32px)
- **Breakpoints** :
  - Mobile : < 768px (1 colonne)
  - Tablet : 768px - 1024px (2 colonnes)
  - Desktop : > 1024px (3-4 colonnes)

### Formes et élévation
- **Petit** : 4px pour les champs
- **Moyen** : 12px pour les contrôles et les alertes
- **Grand** : 16px pour les cartes et panneaux
- **Extra large** : 20px pour les boutons en forme de pilule
- **Élévation** : ombres discrètes; les surfaces tonales assurent l'essentiel de la hiérarchie

---

## 6. Contrastes et accessibilité

### Contraste minimal WCAG AA
- **Texte normal** : Ratio de contraste minimum 4.5:1
- **Texte large (>18px)** : Ratio de contraste minimum 3:1
- **Composants d'interface** : Ratio de contraste minimum 3:1

**Source** : WCAG 2.1 Success Criterion 1.4.3 (Contrast) - https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html

### Vérification des contrastes dans ce design
- Texte principal (#191c1d) sur surface (#f7f9fa) : ratio supérieur à 15:1
- Texte secondaire (#40484a) sur surface (#f7f9fa) : ratio supérieur à 8:1
- Texte sur action primary (#ffffff sur #006874) : ratio supérieur à 6:1
- Contenu de primary-container (#001f24 sur #a1efff) : ratio supérieur à 10:1

### Taille minimale des zones tactiles
- **Taille minimale recommandée** : 44x44 pixels
- **Taille cible** : 48x48 pixels

**Source** : WCAG 2.1 Success Criterion 2.5.5 (Target Size) - https://www.w3.org/WAI/WCAG21/Understanding/target-size.html

**Implémentation** :
- Boutons de navigation : 48x48px
- Boutons d'action : hauteur minimale de 40px, padding horizontal de 24px
- Lien de skip-to-content : 16px vertical, 32px horizontal

### Autres mesures d'accessibilité
- `lang="fr"` sur l'élément html
- Labels liés aux champs via `for` et `id`
- Focus visible avec outline de 3px
- `alt` sur les images
- Ne jamais signaler par la couleur seule (icône ou texte en plus)
- Support du mode de contraste élevé (`@media (prefers-contrast: high)`)
- Support du mouvement réduit (`@media (prefers-reduced-motion: reduce)`)
- Skip-to-content link pour navigation clavier

---

## 7. Maquettes

Les maquettes sont disponibles dans `docs/maquettes/` sous forme de fichiers HTML statiques :
- `accueil.html` - Page d'accueil
- `connexion.html` - Page de connexion
- `liste-clients.html` - Liste des clients
- `dashboard.html` - Tableau de bord

Ces maquettes servent de référence pour l'implémentation finale.

---

## 8. États des composants Material 3

### Boutons
- **Normal** : Bouton principal rempli en primary; action secondaire sans remplissage
- **Survol** : Teinte de surface, sans déplacement ni dégradé
- **Focus** : Anneau visible avec la couleur primary
- **Désactivé** : Couleurs de contenu et de surface désactivées
- **Chargement** : Indicateur circulaire et texte « Chargement... »

### Champs de formulaire
- **Normal** : Surface claire, contour outline, hauteur minimale de 56px
- **Survol** : Contour renforcé
- **Focus** : Contour primary de 2px
- **Erreur** : Contour et message d'erreur avec le rôle error
- **Désactivé** : Contrôle non interactif avec contenu atténué

### Badges de statut
- **Success, Error, Warning, Info** : Conteneur tonal avec texte contrasté correspondant à l'état

### Alertes
- **Success, Error, Warning, Info** : Surface discrète, bordure latérale et texte de la couleur d'état

### Navigation
- **Employé connecté** : Barre latérale persistante avec libellés, regroupement des liens et profil en pied de menu
- **Visiteur** : Barre supérieure avec liens d'accès et création de compte
- **Survol** : Surface tonale, sans déplacement
- **Actif** : Conteneur secondary tonal sur la barre latérale
- **Focus** : Anneau visible, compatible avec la navigation clavier

---

## 9. Responsive

### Mobile (≤ 768px)
- La barre latérale devient un tiroir ouvert depuis la barre supérieure
- La navigation visiteur devient un menu déroulant
- Tableaux défilants horizontalement
- Grid 1 colonne
- Padding réduit
- Taille de police adaptée

### Tablet (769px - 1000px)
- Grid 2 colonnes
- Barre latérale compacte
- Tableaux avec scroll horizontal si nécessaire

### Desktop (> 1000px)
- Grid 3-4 colonnes
- Barre latérale complète et barre supérieure fixe
- Zone de travail centrée dans l'espace restant

---

## 10. JavaScript

### Fonctionnalités JS (`public/assets/js/app.js`)
- Désactivation du bouton submit après le premier clic (anti double envoi)
- Fermeture des alertes
- Menu mobile tiroir avec fermeture par sélection, clic extérieur ou touche Échap
- Validation côté client (optionnelle, la validation serveur est obligatoire)

---

## 11. Bibliothèques externes

### Chart.js
- **Version** : 4.4.0
- **Source** : CDN jsdelivr
- **Justification** : Bibliothèque légère, bien documentée, supporte les graphiques en barres nécessaires pour le tableau de bord (CA mensuel)
- **Accessibilité** : Fournit texte alternatif, support ARIA

---

## 12. Choix techniques justifiés

### CSS personnalisé vs Framework CSS
- **Choix** : CSS personnalisé avec variables CSS
- **Justification** :
  - Contrôle total sur le design
  - Pas de dépendance lourde
  - Taille de fichier optimisé
  - Maintenance simplifiée pour un projet de cette taille
  - Variables CSS facilitent les thèmes et la maintenance

### Police système Roboto
- **Choix** : Roboto avec fallback sans sérif du système
- **Justification** :
  - Cohérence avec Material Design 3
  - Pas de téléchargement de police tiers
  - Rendu local rapide et prise en charge des caractères français

### Icônes SVG inline
- **Choix** : SVG inline dans le HTML
- **Justification** :
  - Pas de dépendance externe
  - Contrôle total sur le style via CSS
  - Performance (pas de requête HTTP supplémentaire)
  - Accessibilité native (aria-hidden, focusable)

### Chart.js
- **Choix** : Chart.js via CDN
- **Justification** :
  - Léger (~60KB gzipped)
  - API simple
  - Graphiques en barres adaptés au CA mensuel
  - Responsive par défaut
  - Support d'accessibilité de base

---

## 13. Notes de recherche

### Recherche avec délai (debounce)
- **Décision** : Pas de debounce pour la recherche
- **Justification** : Bouton "Rechercher" explicite plutôt que recherche à la frappe
- **Raison** : Évite les requêtes inutiles, plus clair pour l'utilisateur, compatible avec l'approche pagination côté serveur

### Pagination côté serveur
- **Décision** : Pagination côté serveur (LIMIT/OFFSET SQL)
- **Justification** :
  - Performance avec grandes quantités de données
  - Consistent avec les filtres et tri
  - Évite de charger toutes les données inutilement
  - Meilleure expérience utilisateur sur mobile

### Tri avec liste blanche
- **Décision** : Liste blanche de colonnes autorisées pour le tri
- **Justification** : Sécurité - empêche l'injection SQL via le paramètre de tri

---

## 14. Points à améliorer (itérations futures)

- [ ] Tests utilisateurs réels sur les personas identifiés
- [ ] Validation des contrastes avec outil d'audit (ex: axe DevTools)
- [ ] Animation de transition entre pages
- [ ] Mode sombre/clair (toggle)
- [ ] Export des données (CSV, PDF)
- [ ] Notifications push pour les alertes dashboard
## Profil utilisateur et contrat imprimable

- La fiche profil rassemble les informations du compte, son rôle, le statut de vérification de l'adresse e-mail, la photo, les coordonnées et le changement de mot de passe.
- Les photos de profil sont stockées sous `public/assets/images/profiles/` avec des noms construits à partir de l'identifiant utilisateur. Les formats autorisés sont JPG, PNG et WebP ; la taille est limitée à 2 Mo et le contenu du fichier est contrôlé côté serveur.
- Le même contrat imprimable est proposé à tous les rôles autorisés à consulter une location. Il affiche la personne qui a créé le contrat et son rôle ; les actions de gestion restent soumises aux permissions habituelles.
- Les informations absentes du modèle de données (raison sociale, NIF/STAT, assurance, franchise, garantie et états des lieux) restent à compléter avant signature. Faire vérifier le modèle selon la réglementation applicable à Madagascar avant de l'utiliser comme contrat définitif.

## Photos du parc automobile

La liste des véhicules utilise des cartes responsives avec photo illustrative, statut, tarif journalier, année, catégorie, agence et immatriculation. Les visuels correspondent aux modèles de démonstration et sont stockés sous `public/assets/images/vehicles/`. Ils ne représentent pas nécessairement les exemplaires exacts de la flotte.

Les crédits et licences des images Wikimedia Commons sont conservés ci-dessous. Pour les fichiers CC BY-SA, garder l'attribution et la licence lors de toute réutilisation.

| Fichier | Modèle | Auteur | Licence et source |
|---|---|---|---|
| `fleet-01.jpg` | Renault Clio | Alexander Migl | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Renault_Clio_VI_IMG_4563.jpg) |
| `fleet-02.jpg` | Peugeot 208 | Charles from Port Chester, New York | [CC0](https://creativecommons.org/publicdomain/zero/1.0/) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Peugeot_208_1.2_PureTech_100_GT_Line_(2023)_(54721349756).jpg) |
| `fleet-03.jpg` | Toyota Corolla | オーバードライブ83 | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:2019-2022_Toyota_Corolla_G-X_1.8_3BA-ZRE212_(20220911).jpg) |
| `fleet-04.jpg` | Volkswagen Passat | Jengtingchen | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Volkswagen_Passat_PHEV_001.jpg) |
| `fleet-05.jpg` | Toyota Land Cruiser | Tokumeigakarinoaoshima | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Toyota_LAND_CRUISER_GR_SPORT_(3BA-VJA300W-GNUSZ)_front.jpg) |
| `fleet-06.jpg` | Nissan Patrol | TTTNIS | [CC0](https://creativecommons.org/publicdomain/zero/1.0/) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Nissan_Patrol_V6T_LE_Titanium.jpg) |
| `fleet-07.jpg` | Mercedes Vito | Vauxford | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:2017_Mercedes-Benz_Vito_111_CDi_1.6.jpg) |
| `fleet-08.jpg` | Renault Trafic | Rudolf Stricker | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Renault_Trafic_front_20080106.jpg) |
| `fleet-09.jpg` | Citroën C3 | Charles from Port Chester, New York | [CC0](https://creativecommons.org/publicdomain/zero/1.0/) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Citro%C3%ABn_C3_1.2_PureTech_82_(2018)_(54847267292).jpg) |
| `fleet-10.jpg` | Ford Fiesta | Damian B Oh | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Ford_Fiesta_ST_Line_B479_Chrome_Blue_(1).jpg) |
| `fleet-11.jpg` | Hyundai Elantra | Damian B Oh | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Hyundai_Avante_2.0_Inspiration_CN8_Goyo_Copper_Pearl_(5).jpg) |
| `fleet-12.jpg` | Mitsubishi Pajero | TTTNIS | Domaine public · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Mitsubishi_Pajero_Exceed.jpg) |
| `fleet-13.jpg` | Toyota Hiace | EurovisionNim | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:2017_Toyota_HiAce_(TRH201R)_LWB_van_(2018-10-01)_01.jpg) |
| `fleet-14.jpg` | Dacia Sandero | Alexander Migl | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Dacia_Sandero_III_1X7A0382.jpg) |
| `fleet-15.jpg` | Kia Rio | EurovisionNim | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0) · [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:2017_Kia_Rio_(YB)_S_5-door_hatchback_(2017-07-15)_01.jpg) |
