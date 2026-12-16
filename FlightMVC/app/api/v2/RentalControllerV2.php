<?php
declare(strict_types=1);

class RentalControllerV2
{
    public static function lister(): void
    {
        // Paramètres de pagination et filtre
        $page = max(1, (int) (Flight::request()->query['page'] ?? 1));
        $limite = max(1, min(100, (int) (Flight::request()->query['limite'] ?? 10)));
        $decalage = ($page - 1) * $limite;
        $statut = Flight::request()->query['statut'] ?? null;

        $liste = Rental::lister($statut, $limite, $decalage);
        $total = Rental::compter($statut);

        // Appliquer le présentateur
        $liste = array_map([RentalPresenterV2::class, 'presenter'], $liste);

        // Enveloppe de réponse v2
        $response = [
            'data' => $liste,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total
            ]
        ];

        Reponse::ok($response);
    }

    public static function lire(int $id): void
    {
        $rental = Rental::trouver($id);

        if ($rental === null) {
            Reponse::erreurV2('RESSOURCE_INEXISTANTE', 'Location introuvable', null, 404);
            return;
        }

        $rental = RentalPresenterV2::presenter($rental);

        // Enveloppe de réponse v2
        $response = [
            'data' => $rental
        ];

        Reponse::ok($response);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurV2('JSON_INVALIDE', 'Corps JSON invalide');
            return;
        }

        // Validation détaillée
        $erreurs = [];
        if (empty($data['customer_id'])) $erreurs['customer_id'] = 'obligatoire';
        if (empty($data['user_id'])) $erreurs['user_id'] = 'obligatoire';
        if (empty($data['start_date'])) $erreurs['start_date'] = 'obligatoire';
        if (empty($data['end_date'])) $erreurs['end_date'] = 'obligatoire';
        if (empty($data['lines']) || !is_array($data['lines'])) $erreurs['lines'] = 'obligatoire';

        if (!empty($erreurs)) {
            Reponse::erreurV2('VALIDATION', 'Erreur de validation', $erreurs);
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
            Flight::response()->header('Location', "/api/v2/rentals/$id");
            $response = [
                'data' => ['id' => $id]
            ];
            Reponse::ok($response, 201);
        } catch (Exception $e) {
            Reponse::erreurV2('ERREUR_CREATION', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public static function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurV2('JSON_INVALIDE', 'Corps JSON invalide');
            return;
        }

        $rental = Rental::trouver($id);
        if ($rental === null) {
            Reponse::erreurV2('RESSOURCE_INEXISTANTE', 'Location introuvable', null, 404);
            return;
        }

        // Validation détaillée
        $erreurs = [];
        if (empty($data['start_date'])) $erreurs['start_date'] = 'obligatoire';
        if (empty($data['end_date'])) $erreurs['end_date'] = 'obligatoire';
        if (empty($data['lines']) || !is_array($data['lines'])) $erreurs['lines'] = 'obligatoire';

        if (!empty($erreurs)) {
            Reponse::erreurV2('VALIDATION', 'Erreur de validation', $erreurs);
            return;
        }

        $model = new Rental();
        try {
            $model->update($id, $data['start_date'], $data['end_date'], $data['lines']);
            $response = [
                'data' => ['id' => $id]
            ];
            Reponse::ok($response, 200);
        } catch (Exception $e) {
            Reponse::erreurV2('ERREUR_MODIFICATION', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    public static function supprimer(int $id): void
    {
        $rental = Rental::trouver($id);
        if ($rental === null) {
            Reponse::erreurV2('RESSOURCE_INEXISTANTE', 'Location introuvable', null, 404);
            return;
        }

        $model = new Rental();
        $model->delete($id);
        Reponse::ok(null, 204);
    }
}
