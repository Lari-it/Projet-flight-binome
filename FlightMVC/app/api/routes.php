<?php
declare(strict_types=1);

Flight::group('/api/v1', function () {
    Flight::route('GET /rentals',      function() { (new RentalControllerV1())->lister(); });
    Flight::route('GET /rentals/@id',  function($id) { (new RentalControllerV1())->lire((int) $id); });
});
