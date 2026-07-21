<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ouvrage extends Model
{
    use HasFactory;

    protected $table = '_ouvrages';

    // Indique les champs remplissables (pour éviter les erreurs de sécurité)
    protected $fillable = [
        'isbn',
        'titre',
        'code',
        'quantite',
        'status', // Vérifiez s'il ne faut pas 'statut' (avec un 't') selon votre migration
        'cote',
        'type_document',
        'confidentialite',
        'categorie_id',
        'auteur_id'
    ];

    // Un ouvrage appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    // Un ouvrage peut avoir plusieurs emprunts
    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'ouvrage_id');
    }
}