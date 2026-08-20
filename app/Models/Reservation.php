<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
   protected $fillable = [
        'user_id',
        'trajet_id',
        'nombre_places',
        'places',
        'telephone',
        'assurance',
        'bagage',
        'montant_total',
        'status',
    ];


    // Reservation appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    // Reservation appartient à un trajet
    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
}
