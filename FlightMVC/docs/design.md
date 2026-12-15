# Design System - Car Rental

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

## 4. Charte graphique

### Palette de couleurs

#### Couleurs principales
- **Background primaire** : `#020C10` (Noir profond)
- **Background secondaire** : `#032A35` (Bleu nuit sombre)
- **Background tertiaire** : `#14677D` (Bleu cyan)
- **Bordure** : `#55A9C0` (Cyan clair)

#### Dégradé rouge (accent principal)
- **Dégradé** : `linear-gradient(135deg, #dc2626 0%, #991b1b 50%, #7f1d1d 100%)`
- **Rouge solide** : `#dc2626`
- **Rouge clair** : `#f87171`
- **Rouge sombre** : `#7f1d1d`
- **Rouge accent** : `#ef4444`

#### Couleurs de texte
- **Texte primaire** : `#ffffff` (Blanc)
- **Texte secondaire** : `#e5e5e5` (Gris clair)
- **Texte muted** : `#a3a3a3` (Gris moyen)
- **Texte rouge** : `#fca5a5` (Rouge clair pour liens)

#### Couleurs d'état
- **Succès** : `#22c55e` (Vert)
- **Erreur** : `#ef4444` (Rouge)
- **Info** : `#3b82f6` (Bleu)
- **Avertissement** : `#f59e0b` (Orange)
- **Accent** : `#55A9C0` (Cyan)

### Typographie
- **Famille** : Poppins (Google Fonts)
- **Fallback** : -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif
- **Hiérarchie** :
  - H1 : 56px, extrabold (800)
  - H2 : 42px, bold (700)
  - H3 : 32px, bold (700)
  - H4 : 24px, bold (700)
  - Corps : 18px, regular (400)
  - Small : 16px, medium (500)
  - XS : 14px, medium (500)

### Logo
- **Type** : SVG personnalisé (voiture stylisée)
- **Couleur** : Dégradé rouge avec bordure cyan
- **Style** : Moderne, dynamique avec lignes de vitesse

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

### Hiérarchie typographique
1. **H1** (56px) : Titres de page principale
2. **H2** (42px) : Titres de section
3. **H3** (32px) : Sous-titres
4. **H4** (24px) : Titres de carte
5. **Corps** (18px) : Texte de contenu
6. **Small** (16px) : Labels, boutons
7. **XS** (14px) : Légendes, messages d'erreur

---

## 6. Contrastes et accessibilité

### Contraste minimal WCAG AA
- **Texte normal** : Ratio de contraste minimum 4.5:1
- **Texte large (>18px)** : Ratio de contraste minimum 3:1
- **Composants d'interface** : Ratio de contraste minimum 3:1

**Source** : WCAG 2.1 Success Criterion 1.4.3 (Contrast) - https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html

### Vérification des contrastes dans ce design
- Texte blanc (#ffffff) sur fond noir (#020C10) : Ratio ~21:1 ✓
- Texte gris clair (#e5e5e5) sur fond bleu nuit (#032A35) : Ratio ~12:1 ✓
- Texte rouge clair (#fca5a5) sur fond noir (#020C10) : Ratio ~8:1 ✓
- Cyan (#55A9C0) sur fond noir (#020C10) : Ratio ~7:1 ✓

### Taille minimale des zones tactiles
- **Taille minimale recommandée** : 44x44 pixels
- **Taille cible** : 48x48 pixels

**Source** : WCAG 2.1 Success Criterion 2.5.5 (Target Size) - https://www.w3.org/WAI/WCAG21/Understanding/target-size.html

**Implémentation** :
- Boutons de navigation : 52x52px
- Boutons d'action : padding minimum 16px vertical, 32px horizontal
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

## 8. États des composants

### Boutons
- **Normal** : Fond transparent, bordure cyan, texte cyan
- **Survol** : Fond dégradé rouge, texte blanc, ombre rouge
- **Focus** : Outline cyan 3px
- **Actif** : Fond dégradé rouge, texte blanc
- **Désactivé** : Opacité 0.5, curseur not-allowed
- **Chargement** : Spinner animé, texte "Chargement..."

### Champs de formulaire
- **Normal** : Fond bleu nuit, bordure cyan clair transparente
- **Survol** : Bordure cyan, fond bleu cyan
- **Focus** : Bordure cyan, ombre cyan 4px, fond bleu cyan
- **Erreur** : Bordure rouge, ombre rouge 4px
- **Désactivé** : Opacité 0.5, curseur not-allowed

### Badges de statut
- **Success** : Fond vert transparent, bordure verte, texte vert
- **Error** : Fond rouge transparent, bordure rouge, texte rouge
- **Warning** : Fond orange transparent, bordure orange, texte orange
- **Info** : Fond bleu transparent, bordure bleue, texte bleu

### Alertes
- **Success** : Bordure gauche verte, texte vert
- **Error** : Bordure gauche rouge, texte rouge
- **Warning** : Bordure gauche orange, texte orange
- **Info** : Bordure gauche bleue, texte bleu
- Bouton de fermeture avec hover opacity

### Navigation
- **Normal** : Fond bleu nuit, bordure cyan clair, texte gris
- **Survol** : Translation Y -3px, ombre rouge, fond dégradé rouge
- **Actif** : Fond dégradé rouge, bordure cyan, ombre rouge
- **Focus** : Outline cyan 3px

---

## 9. Responsive

### Mobile (< 768px)
- Menu repliable (hamburger menu)
- Tableaux défilants horizontalement
- Grid 1 colonne
- Bottom tab bar pour navigation principale
- Padding réduit
- Taille de police adaptée

### Tablet (768px - 1024px)
- Grid 2 colonnes
- Menu desktop
- Tableaux avec scroll horizontal si nécessaire

### Desktop (> 1024px)
- Grid 3-4 colonnes
- Menu desktop complet
- Bottom tab bar masquée

---

## 10. JavaScript

### Fonctionnalités JS (`public/assets/js/app.js`)
- Désactivation du bouton submit après le premier clic (anti double envoi)
- Fermeture des alertes
- Menu mobile toggle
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

### Police Poppins
- **Choix** : Google Fonts Poppins
- **Justification** :
  - Moderne et lisible
  - Plusieurs weights disponibles
  - Bon support des caractères accentués (français)
  - Performance acceptable via Google Fonts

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
