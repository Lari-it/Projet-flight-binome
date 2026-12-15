<?php
declare(strict_types=1);

namespace app\api\v1;

class RentalControllerV1
{
    public static function lister(): void
    {
        $rentalModel = new \Rental();
        $result = $rentalModel->paginate(1, 1000, 'start_date', 'DESC', '', null, null, null, null);
        Flight::json($result['items']);
    }

    public static function lire(int $id): void
    {
        $rentalModel = new \Rental();
        $rental = $rentalModel->find($id);

        if ($rental === null) {
            Flight::json(['erreur' => 'Rental introuvable'], 404);
            return;
        }

        Flight::json($rental);
    }
}
