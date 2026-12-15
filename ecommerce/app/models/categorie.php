<?php
namespace App\Models;

/** Utilisateurs en dur (démo uniquement). */
class categorie
{
    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categorie ORDER BY nom')->fetchAll();
    }

}