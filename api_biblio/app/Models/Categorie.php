<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    // Indique à Laravel d'utiliser la table avec l'underscore
    protected $table = '_categories';

    protected $fillable = [
        'libelle',
        'code',
        'description'
    ];

    public function ouvrages()
    {
        return $this->hasMany(Ouvrage::class, 'categorie_id');
    }
}