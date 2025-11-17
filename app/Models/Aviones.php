<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Aviones extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "modelo",
        "capacidad"
    ];
    function vuelos()
    {
        return $this->hasMany(Vuelos::class);
    }
}
