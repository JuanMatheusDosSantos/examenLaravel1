<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Aeropuertos extends Model
{    use HasFactory, Notifiable;

    protected $fillable = [
        'codigoAeropuerto',
        'localidad',
        'nombre',
        "pais"
    ];
    protected $hidden = [
        'codigoAeropuerto'
    ];

    function vuelos()
    {
        return $this->belongsToMany(Vuelos::class)->withTimestamps();
    }
}
