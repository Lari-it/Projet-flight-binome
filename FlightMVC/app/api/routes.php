<?php
declare(strict_types=1);

Flight::group('/api/v1', function () {
    Flight::route('GET /rentals',      function() { (new RentalControllerV1())->lister(); });
    Flight::route('GET /rentals/@id',  function($id) { (new RentalControllerV1())->lire((int) $id); });
    Flight::route('POST /rentals',     function() { (new RentalControllerV1())->creer(); });
    Flight::route('PUT /rentals/@id',  function($id) { (new RentalControllerV1())->modifier((int) $id); });
    Flight::route('DELETE /rentals/@id', function($id) { (new RentalControllerV1())->supprimer((int) $id); });
});
