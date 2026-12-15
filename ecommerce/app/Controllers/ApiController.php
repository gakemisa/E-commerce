<?php
namespace App\Controllers;

use App\Models\categorie;
use Flight;

class ApiController{
    public function categorie(string $id): void {
        $cat = (new categorie())->find_categorie($id);
        Flight::render('layout', ['c' => $cat]);
    }
    public function page(): void{
        (new PageModel())->page();
    }
}