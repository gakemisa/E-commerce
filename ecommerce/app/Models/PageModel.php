<?php
namespace App\Models;
use Flight;
class PageModel{

    public function page(): void{
        $cats = (new categorie())->liste_categories();
        Flight::render('partials/header', ['categories' => $cats], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render('home', [], 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);

    }

}