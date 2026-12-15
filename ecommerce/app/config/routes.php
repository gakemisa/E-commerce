<?php
use App\Controllers\ApiController;

Flight::group('', function () {
    Flight::route('GET /',                      [ApiController::class, 'page']);
    Flight::route('GET /categorie/@id:[0-9]+',   [ApiController::class, 'categorie']);
});
