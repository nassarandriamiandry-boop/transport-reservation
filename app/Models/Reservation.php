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
        'payment_status',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
}
