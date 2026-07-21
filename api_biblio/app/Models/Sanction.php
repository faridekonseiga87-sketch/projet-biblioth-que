<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanction extends Model
{
    use HasFactory;

    // Préciser explicitement le nom de la table si elle utilise un underscore
    protected $table = '_sanction';

    protected $fillable = [
        'emprunt_id',
        'motif',
        'date_debut',
        'date_fin_prevue',
        'statut_sanction',
    ];

    public function emprunt()
    {
        return $this->belongsTo(Emprunt::class, 'emprunt_id');
    }
}