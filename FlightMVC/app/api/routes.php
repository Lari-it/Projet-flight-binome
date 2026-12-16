<?php
declare(strict_types=1);

// API info endpoint
Flight::route('GET /api', function () {
    Flight::json([
        'versions' => [
            [
                'version' => 'v1',
                'etat' => 'depréciee',
                'url' => '/api/v1',
                'sunset' => 'Wed, 30 Jun 2027 23:59:59 GMT'
            ],
            [
                'version' => 'v2',
                'etat' => 'stable',
                'url' => '/api/v2',
                'sunset' => null
            ]
        ]
    ]);
});

// Version entry points are linked by the API catalogue.
Flight::route('GET /api/v1', function () {
    Flight::response()->header('X-API-Version', '1');
    Flight::response()->header('Deprecation', 'true');
    Flight::response()->header('Sunset', 'Wed, 30 Jun 2027 23:59:59 GMT');
    Flight::response()->header('Link', '</api/v2>; rel="successor-version"');
    Flight::json([
        'version' => 'v1',
        'etat' => 'dépréciée',
        'ressources' => ['/api/v1/rentals']
    ]);
});

Flight::route('GET /api/v2', function () {
    Flight::response()->header('X-API-Version', '2');
    Flight::json([
        'version' => 'v2',
        'etat' => 'stable',
        'ressources' => ['/api/v2/rentals']
    ]);
});

// API v1 routes
Flight::group('/api/v1', function () {
    Flight::route('GET /rentals',      [RentalControllerV1::class, 'lister']);
    Flight::route('GET /rentals/@id',  [RentalControllerV1::class, 'lire']);
    Flight::route('POST /rentals',     [RentalControllerV1::class, 'creer']);
    Flight::route('PUT /rentals/@id',  [RentalControllerV1::class, 'modifier']);
    Flight::route('DELETE /rentals/@id', [RentalControllerV1::class, 'supprimer']);
}, [new ApiVersionMiddleware(), new DeprecationMiddleware()]);

// API v2 routes
Flight::group('/api/v2', function () {
    Flight::route('GET /rentals',      [RentalControllerV2::class, 'lister']);
    Flight::route('GET /rentals/@id',  [RentalControllerV2::class, 'lire']);
    Flight::route('POST /rentals',     [RentalControllerV2::class, 'creer']);
    Flight::route('PUT /rentals/@id',  [RentalControllerV2::class, 'modifier']);
    Flight::route('DELETE /rentals/@id', [RentalControllerV2::class, 'supprimer']);
}, [new ApiVersionMiddleware()]);
