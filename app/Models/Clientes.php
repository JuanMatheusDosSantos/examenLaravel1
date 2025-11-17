<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Clientes extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "nombre",
        "apellidos",
        "dni",
        "telefono",
        "email"
    ];

    function vuelos()
    {
        return $this->belongsTo(Vuelos::class)->withTimestamps();
    }


}
