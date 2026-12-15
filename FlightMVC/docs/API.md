# API Documentation — FlightMVC Rental Service

## Overview

RESTful API pour la gestion des locations de véhicules. Deux versions sont disponibles : v1 (dépréciée) et v2 (stable).

**Base URL** : `http://localhost:8000`

---

## Version 1 — `/api/v1` (Dépréciée)

⚠️ **Cette version est dépréciée et sera retirée le 30 juin 2027.** Migrez vers la v2.

### Routes

| Verbe | Route | Description | Codes de retour |
|-------|-------|-------------|-----------------|
| GET | `/api/v1/rentals` | Lister toutes les locations | 200, 404 |
| GET | `/api/v1/rentals/@id` | Lire une location par ID | 200, 404 |
| POST | `/api/v1/rentals` | Créer une nouvelle location | 201, 400 |
| PUT | `/api/v1/rentals/@id` | Modifier une location | 200, 400, 404 |
| DELETE | `/api/v1/rentals/@id` | Supprimer une location | 204, 404 |

### Exemples

#### GET /api/v1/rentals

```bash
curl -i http://localhost:8000/api/v1/rentals
```

**Réponse** (200) :
```json
[
  {
    "id": 1,
    "customer_id": 1,
    "user_id": 1,
    "start_date": "2026-12-15",
    "end_date": "2026-12-20",
    "total": 250000,
    "status": "ongoing",
    "created_at": "2026-12-15 10:00:00",
    "updated_at": "2026-12-15 10:00:00"
  }
]
```

#### GET /api/v1/rentals/@id

```bash
curl -i http://localhost:8000/api/v1/rentals/1
```

**Réponse** (200) :
```json
{
  "id": 1,
  "customer_id": 1,
  "user_id": 1,
  "start_date": "2026-12-15",
  "end_date": "2026-12-20",
  "total": 250000,
  "status": "ongoing",
  "created_at": "2026-12-15 10:00:00",
  "updated_at": "2026-12-15 10:00:00"
}
```

**Réponse** (404) :
```json
{
  "erreur": "Location introuvable"
}
```

#### POST /api/v1/rentals

```bash
curl -i -X POST http://localhost:8000/api/v1/rentals \
  -H "Content-Type: application/json" \
  -d '{
    "customer_id": 1,
    "user_id": 1,
    "start_date": "2026-12-15",
    "end_date": "2026-12-20",
    "lines": [
      {"vehicle_id": 1, "applied_daily_price": 50000}
    ]
  }'
```

**Réponse** (201) :
```json
{
  "id": 2
}
```

**En-tête** : `Location: /api/v1/rentals/2`

**Réponse** (400) :
```json
{
  "erreur": "customer_id: obligatoire, start_date: obligatoire"
}
```

#### PUT /api/v1/rentals/@id

```bash
curl -i -X PUT http://localhost:8000/api/v1/rentals/1 \
  -H "Content-Type: application/json" \
  -d '{
    "start_date": "2026-12-16",
    "end_date": "2026-12-25",
    "lines": [
      {"vehicle_id": 1, "applied_daily_price": 50000}
    ]
  }'
```

**Réponse** (200) :
```json
{
  "id": 1
}
```

#### DELETE /api/v1/rentals/@id

```bash
curl -i -X DELETE http://localhost:8000/api/v1/rentals/1
```

**Réponse** (204) : (corps vide)

---

## Version 2 — `/api/v2` (Stable)

### Routes

| Verbe | Route | Description | Codes de retour |
|-------|-------|-------------|-----------------|
| GET | `/api/v2/rentals` | Lister les locations (pagination + filtre) | 200, 404 |
| GET | `/api/v2/rentals/@id` | Lire une location par ID | 200, 404 |
| POST | `/api/v2/rentals` | Créer une nouvelle location | 201, 400 |
| PUT | `/api/v2/rentals/@id` | Modifier une location | 200, 400, 404 |
| DELETE | `/api/v2/rentals/@id` | Supprimer une location | 204, 404 |

### Paramètres de requête (GET /api/v2/rentals)

| Paramètre | Type | Description | Exemple |
|-----------|------|-------------|---------|
| page | entier | Numéro de page (défaut: 1) | `?page=2` |
| limite | entier | Nombre d'éléments par page (défaut: 10, max: 100) | `?limite=20` |
| statut | string | Filtrer par statut (ongoing, finished, cancelled) | `?statut=ongoing` |

### Exemples

#### GET /api/v2/rentals

```bash
curl -i "http://localhost:8000/api/v2/rentals?page=1&limite=10&statut=ongoing"
```

**Réponse** (200) :
```json
{
  "data": [
    {
      "id": 1,
      "customer_id": 1,
      "user_id": 1,
      "start_date": "2026-12-15",
      "end_date": "2026-12-20",
      "total": {
        "valeur": 250000,
        "devise": "MGA"
      },
      "status": "ongoing",
      "created_at": "2026-12-15 10:00:00",
      "updated_at": "2026-12-15 10:00:00"
    }
  ],
  "meta": {
    "page": 1,
    "limite": 10,
    "total": 42
  }
}
```

#### GET /api/v2/rentals/@id

```bash
curl -i http://localhost:8000/api/v2/rentals/1
```

**Réponse** (200) :
```json
{
  "data": {
    "id": 1,
    "customer_id": 1,
    "user_id": 1,
    "start_date": "2026-12-15",
    "end_date": "2026-12-20",
    "total": {
      "valeur": 250000,
      "devise": "MGA"
    },
    "status": "ongoing",
    "created_at": "2026-12-15 10:00:00",
    "updated_at": "2026-12-15 10:00:00"
  }
}
```

**Réponse** (404) :
```json
{
  "erreur": {
    "code": "RESSOURCE_INEXISTANTE",
    "message": "Location introuvable"
  }
}
```

#### POST /api/v2/rentals

```bash
curl -i -X POST http://localhost:8000/api/v2/rentals \
  -H "Content-Type: application/json" \
  -d '{
    "customer_id": 1,
    "user_id": 1,
    "start_date": "2026-12-15",
    "end_date": "2026-12-20",
    "lines": [
      {"vehicle_id": 1, "applied_daily_price": 50000}
    ]
  }'
```

**Réponse** (201) :
```json
{
  "data": {
    "id": 2
  }
}
```

**En-tête** : `Location: /api/v2/rentals/2`

**Réponse** (400) :
```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Erreur de validation",
    "champs": {
      "customer_id": "obligatoire",
      "start_date": "obligatoire"
    }
  }
}
```

#### PUT /api/v2/rentals/@id

```bash
curl -i -X PUT http://localhost:8000/api/v2/rentals/1 \
  -H "Content-Type: application/json" \
  -d '{
    "start_date": "2026-12-16",
    "end_date": "2026-12-25",
    "lines": [
      {"vehicle_id": 1, "applied_daily_price": 50000}
    ]
  }'
```

**Réponse** (200) :
```json
{
  "data": {
    "id": 1
  }
}
```

#### DELETE /api/v2/rentals/@id

```bash
curl -i -X DELETE http://localhost:8000/api/v2/rentals/1
```

**Réponse** (204) : (corps vide)

---

## Différences entre v1 et v2

| # | Changement | v1 | v2 |
|---|------------|----|----|
| 1 | Enveloppe de la réponse | `[ {...}, {...} ]` | `{ "data": [...], "meta": {...} }` |
| 2 | Forme du montant | `250000` (entier) | `{ "valeur": 250000, "devise": "MGA" }` |
| 3 | Pagination | aucune | `?page=1&limite=10` + `meta` |
| 4 | Filtre | aucun | `?statut=ongoing` |
| 5 | Format d'erreur | `{ "erreur": "..." }` | `{ "erreur": { "code": "...", "message": "...", "champs": {...} } }` |

---

## Calendrier de dépréciation

| Version | Statut | Date de dépréciation | Date de retrait (Sunset) |
|---------|--------|----------------------|--------------------------|
| v1 | Dépréciée | 15 décembre 2026 | 30 juin 2027 |
| v2 | Stable | - | - |

---

## Migration de v1 vers v2

Pour migrer un client v1 vers v2 :
1. Remplacez `/api/v1` par `/api/v2` dans toutes les URLs.
2. Adaptez votre code pour lire les données dans `data` au lieu du tableau racine.
3. Transformez le montant : utilisez `data.total.valeur` au lieu de `data.total`.
4. Utilisez `meta` pour la pagination (`page`, `limite`, `total`).
5. Mettez à jour le traitement des erreurs pour lire `erreur.code`, `erreur.message` et `erreur.champs`.
