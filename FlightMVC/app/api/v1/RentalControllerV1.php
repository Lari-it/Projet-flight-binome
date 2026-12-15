<?php
declare(strict_types=1);

class RentalControllerV1
{
    public function lister(): void
    {
        $rentalModel = new Rental();
        $result = $rentalModel->paginate(1, 1000, 'start_date', 'DESC', '', null, null, null, null);
        Flight::json($result['items']);
    }

    public function lire(int $id): void
    {
        $rentalModel = new Rental();
        $rental = $rentalModel->find($id);

        if ($rental === null) {
            Flight::json(['erreur' => 'Rental introuvable'], 404);
            return;
        }

        Flight::json($rental);
    }
}
