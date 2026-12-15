<?php
namespace App\Models;

/** Utilisateurs en dur (démo uniquement). */
class categorie
{
    public function liste_categories(): array
    {
        return Flight::db()->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }
    public function find_categorie($cat): array
    {
        return Flight::db()->query('SELECT * FROM categorie where id='.$cat)->fetch();
    }
}