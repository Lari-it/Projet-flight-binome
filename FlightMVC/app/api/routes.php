<?php
declare(strict_types=1);

use app\api\v1\RentalControllerV1;

Flight::group('/api/v1', function () {
    Flight::route('GET /rentals',      [RentalControllerV1::class, 'lister']);
    Flight::route('GET /rentals/@id',  [RentalControllerV1::class, 'lire']);
});
