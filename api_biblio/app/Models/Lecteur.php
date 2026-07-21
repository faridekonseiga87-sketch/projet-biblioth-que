<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecteur extends Model
{
    use HasFactory;

    // Indique explicitement le nom de la table pour éviter les erreurs de correspondance
    protected $table = 'lecteurs';

    protected $fillable = [
        'cnib',
        'nom',
        'prenom',
        'email',
        'structure',
        'fonction',
        'matricule',
        'telephone',
        'status',
    ];

    // Relation avec les emprunts
    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'lecteur_id');
    }
}