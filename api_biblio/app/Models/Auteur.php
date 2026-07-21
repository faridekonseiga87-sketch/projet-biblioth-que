<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    use HasFactory;

    // Indique à Laravel d'utiliser la table personnalisée avec l'underscore
    protected $table = '_auteurs';

    // Champs autorisés pour l'insertion (mass assignment)
    protected $fillable = [
        'nom',
        'prenom',
        'biographie',
    ];

    /**
     * Relation : Un auteur peut écrire plusieurs ouvrages.
     */
    public function ouvrages()
    {
        return $this->hasMany(Ouvrage::class, 'auteur_id');
    }
}