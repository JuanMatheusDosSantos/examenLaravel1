<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Vuelos extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "aeropuerto_origen_id",
        "aeropuerto_destino_id",
        "avion_id",
        "hora_salida",
        "fecha_salida",
        "hora_llegada",
        "fecha_llegada",
        "piloto_id"
    ];

    function aeropuerto_origen()
    {
        return $this->hasOne(Aeropuertos::class);
    }

    function aeropuerto_destino()
    {
        return $this->hasOne(Aeropuertos::class);
    }

    function piloto()
    {
        return $this->hasOne(Pilotos::class);
    }

    function Clientes()
    {
        return $this->belongsToMany(Clientes::class);
    }
    function avion()
    {
        return $this->belongsTo(Aviones::class);
    }
}
