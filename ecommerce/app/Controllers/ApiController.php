<?php
namespace App\Controllers;

use App\Models\categorie;
use Flight;

class ApiController{
    public function categorie(string $id): void {
        $cat = new PageModel(Flight::base());
        $categorie = $cat -> findcat((int))
        Flight::render('layout', ['c' => $categorie]);
    }
}