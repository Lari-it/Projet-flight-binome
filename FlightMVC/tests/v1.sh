#!/bin/bash
BASE=http://localhost:8000/api/v1

echo "=== Test v1.sh - Non-régression ==="
echo ""

echo "1. Liste des rentals"
curl -s $BASE/rentals > /tmp/v1_liste.json
echo "Sauvegardé dans /tmp/v1_liste.json"
echo ""

echo "2. Un rental (id 1)"
curl -s $BASE/rentals/1 > /tmp/v1_une.json
echo "Sauvegardé dans /tmp/v1_une.json"
echo ""

echo "3. Rental inexistant (404)"
curl -s $BASE/rentals/99999 > /tmp/v1_404.json
echo "Sauvegardé dans /tmp/v1_404.json"
echo ""

echo "4. Route inexistante (404)"
curl -s $BASE/inconnu > /tmp/v1_route_404.json
echo "Sauvegardé dans /tmp/v1_route_404.json"
echo ""

echo "5. Création (POST)"
curl -s -X POST $BASE/rentals \
  -H "Content-Type: application/json" \
  -d '{"customer_id":1,"user_id":1,"start_date":"2026-12-15","end_date":"2026-12-20","lines":[{"vehicle_id":1,"applied_daily_price":50000}]}' > /tmp/v1_creation.json
echo "Sauvegardé dans /tmp/v1_creation.json"
echo ""

echo "6. Validation (400)"
curl -s -X POST $BASE/rentals \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":1}' > /tmp/v1_validation.json
echo "Sauvegardé dans /tmp/v1_validation.json"
echo ""

echo "=== Tests terminés ==="
