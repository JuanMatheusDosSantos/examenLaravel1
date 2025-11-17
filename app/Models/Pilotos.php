<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pilotos extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        "nombre",
        "licencia"
    ];
    function aeropuerto_salida()
    {
        return $this->belongsTo(Vuelos::class)->withPivot()->withTimestamps();
    }
}
