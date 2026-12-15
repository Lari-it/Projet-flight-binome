#!/bin/bash
BASE=http://localhost:8000/api/v2

echo "=== Test v2.sh - Tests API v2 ==="
echo ""

echo "1. Liste des rentals (avec pagination)"
curl -s "$BASE/rentals?page=1&limite=10" > /tmp/v2_liste.json
echo "Sauvegardé dans /tmp/v2_liste.json"
echo ""

echo "2. Liste des rentals (avec filtre statut)"
curl -s "$BASE/rentals?statut=ongoing" > /tmp/v2_liste_filtre.json
echo "Sauvegardé dans /tmp/v2_liste_filtre.json"
echo ""

echo "3. Un rental (id 1)"
curl -s $BASE/rentals/1 > /tmp/v2_une.json
echo "Sauvegardé dans /tmp/v2_une.json"
echo ""

echo "4. Rental inexistant (404)"
curl -s $BASE/rentals/99999 > /tmp/v2_404.json
echo "Sauvegardé dans /tmp/v2_404.json"
echo ""

echo "5. Route inexistante (404)"
curl -s $BASE/inconnu > /tmp/v2_route_404.json
echo "Sauvegardé dans /tmp/v2_route_404.json"
echo ""

echo "6. Création (POST)"
curl -s -X POST $BASE/rentals \
  -H "Content-Type: application/json" \
  -d '{"customer_id":1,"user_id":1,"start_date":"2026-12-15","end_date":"2026-12-20","lines":[{"vehicle_id":1,"applied_daily_price":50000}]}' > /tmp/v2_creation.json
echo "Sauvegardé dans /tmp/v2_creation.json"
echo ""

echo "7. Validation (400)"
curl -s -X POST $BASE/rentals \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":1}' > /tmp/v2_validation.json
echo "Sauvegardé dans /tmp/v2_validation.json"
echo ""

echo "8. Info API (GET /api)"
curl -s http://localhost:8000/api > /tmp/v2_info.json
echo "Sauvegardé dans /tmp/v2_info.json"
echo ""

echo "=== Tests terminés ==="
