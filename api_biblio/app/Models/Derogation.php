<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Derogation extends Model
{
    protected $guarded = [];
    
    public function utilisateur() { return $this->belongsTo(User::class, 'utilisateur_id'); }
    public function emprunt() { return $this->belongsTo(Emprunt::class); }
}
