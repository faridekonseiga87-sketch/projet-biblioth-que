<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public function lecteur() { return $this->belongsTo(Lecteur::class); }
}
