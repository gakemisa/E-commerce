<?php
use App\Controllers\ApiController;

Flight::group('', function () {
    Flight::route('GET /',                      [ApiController::class, 'index']);
    Flight::route('GET /categorie/@id:[0-9]+',   [AppiController::class, 'categorie']);
});
