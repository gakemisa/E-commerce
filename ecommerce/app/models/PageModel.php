<?php
namespace App\Models;

class PageModel{

    public function page(): void{
        $cats = (new categorie())->liste_categories();
        Flight::render('partials/header', ['categories' => $cats], 'header');
        Flight::render('partials/footer', [], 'footer');
        Flight::render('home', [], 'contenu');
        Flight::render('layout', ['titre' => 'Accueil']);
    }

    public function find(int $id): ?array
    {
        $st = $this->base->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

}