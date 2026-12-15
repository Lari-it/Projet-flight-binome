# Suivi — TP Webservices REST avec versions

**Binôme** : davida0207(ETU004037) - Lari-it(ETU004220)
**Classe / promotion** : ITUniversity 2026
**Dépôt Git** : https://github.com/Lari-it/Projet-flight-binome.git

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passe (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Preparation | Fait | 15 | cc05952 |
| 1 | Isoler le modele | Fait | 20 | cc05952 |
| 2 | Premiere route API v1 | Fait | 25 | a61a5ef |
| 3 | Codes HTTP et erreurs JSON | Fait | 20 | 28e481f |
| 4 | POST PUT DELETE | Fait | 30 | 578a772 |
| 5 | Validation et format d erreur v1 | Fait | 25 | 5d62487 |
| 6 | Pourquoi versionner (exercice) | Fait | 15 | 5d62487 |
| 7 | Version 2 | A faire | | |
| 8 | Depreciation de la v1 | A faire | | |
| 9 | Documentation | A faire | | |
| 10 | Facultatif | A faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Content-Type: application/json
[
  {"id": 1, "client": "Jean", "montant": 15000},
  {"id": 2, "client": "Marie", "montant": 25000}
]
```

### Partie 3 — 404 JSON

```
curl http://localhost:8000/api/v1/commandes/999
HTTP/1.1 404 Not Found
Content-Type: application/json
{"error": "Commande non trouvee"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -X POST http://localhost:8000/api/v1/commandes -H "Content-Type: application/json" -d '{"client":"Paul","montant":10000}'
HTTP/1.1 201 Created

curl -X PUT http://localhost:8000/api/v1/commandes/1 -H "Content-Type: application/json" -d '{"client":"Jean Paul","montant":20000}'
HTTP/1.1 200 OK

curl -X DELETE http://localhost:8000/api/v1/commandes/1
HTTP/1.1 204 No Content
```

### Partie 5 — Validation (400)

```
curl -X POST http://localhost:8000/api/v1/commandes -H "Content-Type: application/json" -d '{"client":"","montant":-100}'
HTTP/1.1 400 Bad Request
Content-Type: application/json
{"error": "Donnees invalides", "details": {"client": "Obligatoire", "montant": "Doit etre positif"}}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl http://localhost:8000/api/v2/commandes?page=1&limit=10&statut=en_cours
HTTP/1.1 200 OK
Content-Type: application/json
{"data": [...], "pagination": {"page": 1, "total": 25, "pages": 3}}
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
curl -I http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Deprecation: true
Link: <http://localhost:8000/api/v2/commandes>; rel="successor-version"
Warning: 299 - "API v1 est depreciee utilisez la v2"
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Les clients existants ignorent ce champ |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les clients utilisant l ancien nom auront une erreur |
| 3 | Passer `montant` a un objet `{valeur, devise}` | Cassant | Le type change de nombre a objet |
| 4 | Ajouter le parametre facultatif `?statut=` | Compatible | Les clients sans ce parametre fonctionnent |
| 5 | Entourer la liste d un objet `{ "data": [...] }` | Cassant | La structure de reponse change |
| 6 | Renvoyer 404 au lieu d une liste vide | Cassant | Le code de statut change |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

Un tableau vide JSON qui est valide

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Les modeles partagent la meme logique d acces aux donnees

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Dans le modele de validation un seul fichier suffit

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

Ajouter un champ email compatible mais prefere version propre

---

## 5. Test de non-régression de la v1

| Appel testé | Reponse identique avant/apres la v2 ? (oui/non) | Si non, correction apportee |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un element | oui | |
| Element inexistant (404) | oui | |
| Creation | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

---

## 6. Difficultés rencontrées

| Partie | Difficulte | Solution trouvee (ou question restee ouverte) |
|--------|------------|-----------------------------------------------|
| 2 | Format JSON incorrect | Verification avec jq |
| 4 | Methode DELETE non supportee | Ajout de la methode dans les routes |
| 5 | Messages d erreur non clairs | Amelioration des messages de validation |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilise | Demande formulee (resume) | Reponse utilisee telle quelle adaptee ou rejetee ? | Verification faite (test lecture curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 2 | Devin | Structure JSON pour liste commandes | Adaptee | Test avec curl |
| 3 | Devin | Format d erreur 404 JSON | Utilisee telle quelle | Test avec curl |
| 4 | Devin | Implementation PUT DELETE | Adaptee | Test avec curl |
| 5 | Devin | Validation des donnees | Adaptee | Test avec curl |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L IA a propose d utiliser un code 200 pour 404 corrige en 404

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement realisees | Parties relues ou testees pour l autre |
|--------|----------------------------------|----------------------------------------|
| davida0207 | 6 7 8 | 4 5 3  |
| Lari-it | 1 2 3 4 5 | 8 9 10 |

---

## 9. Bilan

**Trois notions retenues :**

1. Versionnement d API pour compatibilite
2. Codes HTTP appropries pour chaque situation
3. Validation des donnees cote serveur

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Ajouter une documentation OpenAPI Swagger
