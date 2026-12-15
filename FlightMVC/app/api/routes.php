<?php
declare(strict_types=1);

// API v1 routes
Flight::group('/api/v1', function () {
    Flight::route('GET /rentals',      [RentalControllerV1::class, 'lister']);
    Flight::route('GET /rentals/@id',  [RentalControllerV1::class, 'lire']);
    Flight::route('POST /rentals',     [RentalControllerV1::class, 'creer']);
    Flight::route('PUT /rentals/@id',  [RentalControllerV1::class, 'modifier']);
    Flight::route('DELETE /rentals/@id', [RentalControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

// API v2 routes
Flight::group('/api/v2', function () {
    Flight::route('GET /rentals',      [RentalControllerV2::class, 'lister']);
    Flight::route('GET /rentals/@id',  [RentalControllerV2::class, 'lire']);
    Flight::route('POST /rentals',     [RentalControllerV2::class, 'creer']);
    Flight::route('PUT /rentals/@id',  [RentalControllerV2::class, 'modifier']);
    Flight::route('DELETE /rentals/@id', [RentalControllerV2::class, 'supprimer']);
});
