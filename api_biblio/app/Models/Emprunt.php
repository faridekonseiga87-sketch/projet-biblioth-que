<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $table = '_emprunts';
    
    protected $fillable = [
        'ouvrage_id',
        'lecteur_id',
        'utilisateur_id',
        'date_emprunt',
        'date_retour_prevue',
        'statut',
    ];

    public function ouvrage() 
    { 
        return $this->belongsTo(Ouvrage::class, 'ouvrage_id'); 
    }

    public function lecteur() 
    { 
        return $this->belongsTo(Lecteur::class, 'lecteur_id'); 
    }

    public function utilisateur() 
    { 
        return $this->belongsTo(User::class, 'utilisateur_id'); 
    }

    public function sanction() 
    { 
        return $this->hasOne(Sanction::class, 'emprunt_id'); 
    }

    public function derogation() 
    { 
        return $this->hasOne(Derogation::class, 'emprunt_id'); 
    }
}