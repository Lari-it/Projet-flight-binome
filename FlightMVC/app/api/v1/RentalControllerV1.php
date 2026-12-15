<?php
declare(strict_types=1);

class RentalControllerV1
{
    public static function lister(): void
    {
        $liste = Rental::lister();
        
        // Appliquer le présentateur
        $liste = array_map([RentalPresenterV1::class, 'presenter'], $liste);
        
        Reponse::ok($liste);
    }

    public static function lire(int $id): void
    {
        $rental = Rental::trouver($id);
        
        if ($rental === null) {
            Reponse::erreur('Location introuvable', 404);
            return;
        }
        
        $rental = RentalPresenterV1::presenter($rental);
        Reponse::ok($rental);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        // Validation basique
        $erreurs = [];
        if (empty($data['customer_id'])) $erreurs['customer_id'] = 'obligatoire';
        if (empty($data['user_id'])) $erreurs['user_id'] = 'obligatoire';
        if (empty($data['start_date'])) $erreurs['start_date'] = 'obligatoire';
        if (empty($data['end_date'])) $erreurs['end_date'] = 'obligatoire';
        if (empty($data['lines']) || !is_array($data['lines'])) $erreurs['lines'] = 'obligatoire';

        if (!empty($erreurs)) {
            $message = implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($erreurs), $erreurs));
            Reponse::erreur($message, 400);
            return;
        }

        $model = new Rental();
        try {
            $id = $model->create(
                (int) $data['customer_id'],
                (int) $data['user_id'],
                $data['start_date'],
                $data['end_date'],
                $data['lines']
            );
            Flight::response()->header('Location', "/api/v1/rentals/$id");
            Reponse::ok(['id' => $id], 201);
        } catch (Exception $e) {
            Reponse::erreur('Erreur lors de la création: ' . $e->getMessage(), 400);
        }
    }

    public static function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $rental = Rental::trouver($id);
        if ($rental === null) {
            Reponse::erreur('Location introuvable', 404);
            return;
        }

        // Validation basique
        $erreurs = [];
        if (empty($data['start_date'])) $erreurs['start_date'] = 'obligatoire';
        if (empty($data['end_date'])) $erreurs['end_date'] = 'obligatoire';
        if (empty($data['lines']) || !is_array($data['lines'])) $erreurs['lines'] = 'obligatoire';

        if (!empty($erreurs)) {
            $message = implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($erreurs), $erreurs));
            Reponse::erreur($message, 400);
            return;
        }

        $model = new Rental();
        try {
            $model->update($id, $data['start_date'], $data['end_date'], $data['lines']);
            Reponse::ok(['id' => $id], 200);
        } catch (Exception $e) {
            Reponse::erreur('Erreur lors de la modification: ' . $e->getMessage(), 400);
        }
    }

    public static function supprimer(int $id): void
    {
        $rental = Rental::trouver($id);
        if ($rental === null) {
            Reponse::erreur('Location introuvable', 404);
            return;
        }

        $model = new Rental();
        $model->delete($id);
        Reponse::ok(null, 204);
    }
}
