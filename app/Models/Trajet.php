<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'depart',
        'destination',
        'date_depart',
        'heure_depart',
        'prix'
    ];


    /**
     * Relation Trajet -> Reservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
