<?php

class PageModel{

    public function page(): void{
        $cats = 0;
        Flight::render('partials/header', ['categories' => $cats], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render('home', [], 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);

    }

}