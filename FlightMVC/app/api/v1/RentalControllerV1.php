<?php
declare(strict_types=1);

class RentalControllerV1
{
    public function lister(): void
    {
        $rentalModel = new Rental();
        $result = $rentalModel->paginate(1, 1000, 'start_date', 'DESC', '', null, null, null, null);
        Reponse::ok($result['items']);
    }

    public function lire(int $id): void
    {
        $rentalModel = new Rental();
        $rental = $rentalModel->find($id);

        if ($rental === null) {
            Reponse::erreur('Rental introuvable', 404);
            return;
        }

        Reponse::ok($rental);
    }

    public function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        // Validation des champs requis
        $erreurs = [];
        if (empty($data['customer_id'])) $erreurs[] = 'customer_id obligatoire';
        if (empty($data['user_id'])) $erreurs[] = 'user_id obligatoire';
        if (empty($data['start_date'])) $erreurs[] = 'start_date obligatoire';
        if (empty($data['end_date'])) $erreurs[] = 'end_date obligatoire';
        if (empty($data['vehicle_ids']) || !is_array($data['vehicle_ids'])) $erreurs[] = 'vehicle_ids obligatoire (tableau)';

        if (!empty($erreurs)) {
            Reponse::erreur(implode(', ', $erreurs), 400);
            return;
        }

        if ($data['start_date'] > $data['end_date']) {
            Reponse::erreur('La date de fin doit etre posterieure a la date de debut', 400);
            return;
        }

        try {
            $rentalModel = new Rental();
            $customerModel = new Customer();

            // Verifier client
            if ($customerModel->find((int) $data['customer_id']) === null) {
                Reponse::erreur('Client introuvable', 400);
                return;
            }

            // Preparer les lignes
            $lines = [];
            foreach ($data['vehicle_ids'] as $vehicleId) {
                $price = $rentalModel->getVehiclePrice((int) $vehicleId);
                if ($price !== null) {
                    $lines[] = [
                        'vehicle_id' => (int) $vehicleId,
                        'applied_daily_price' => $price
                    ];
                }
            }

            $rentalId = $rentalModel->create(
                (int) $data['customer_id'],
                (int) $data['user_id'],
                $data['start_date'],
                $data['end_date'],
                $lines
            );

            Flight::response()->header('Location', "/api/v1/rentals/$rentalId");
            Reponse::ok(['id' => $rentalId], 201);
        } catch (Exception $e) {
            Reponse::erreur('Erreur lors de la creation: ' . $e->getMessage(), 500);
        }
    }

    public function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $rentalModel = new Rental();
        $rental = $rentalModel->find($id);

        if ($rental === null) {
            Reponse::erreur('Rental introuvable', 404);
            return;
        }

        // Validation
        $erreurs = [];
        if (empty($data['start_date'])) $erreurs[] = 'start_date obligatoire';
        if (empty($data['end_date'])) $erreurs[] = 'end_date obligatoire';
        if (empty($data['vehicle_ids']) || !is_array($data['vehicle_ids'])) $erreurs[] = 'vehicle_ids obligatoire (tableau)';

        if (!empty($erreurs)) {
            Reponse::erreur(implode(', ', $erreurs), 400);
            return;
        }

        if ($data['start_date'] > $data['end_date']) {
            Reponse::erreur('La date de fin doit etre posterieure a la date de debut', 400);
            return;
        }

        try {
            $lines = [];
            foreach ($data['vehicle_ids'] as $vehicleId) {
                $price = $rentalModel->getVehiclePrice((int) $vehicleId);
                if ($price !== null) {
                    $lines[] = [
                        'vehicle_id' => (int) $vehicleId,
                        'applied_daily_price' => $price
                    ];
                }
            }

            $rentalModel->update($id, $data['start_date'], $data['end_date'], $lines);
            Reponse::ok(['id' => $id, 'message' => 'Rental modifie']);
        } catch (Exception $e) {
            Reponse::erreur('Erreur lors de la modification: ' . $e->getMessage(), 500);
        }
    }

    public function supprimer(int $id): void
    {
        $rentalModel = new Rental();
        $rental = $rentalModel->find($id);

        if ($rental === null) {
            Reponse::erreur('Rental introuvable', 404);
            return;
        }

        $rentalModel->delete($id);
        Flight::json(null, 204);
    }
}
