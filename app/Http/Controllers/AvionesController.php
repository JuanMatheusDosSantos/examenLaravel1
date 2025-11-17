<?php

namespace App\Http\Controllers;

use App\Models\Vuelos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Aviones;

class AvionesController extends Controller
{
    function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            "modelo" => "required|string|max:255",
            "capacidad" => "required|string|max:255",
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $avion = Aviones::create([
                "modelo" => $request->get("modelo"),
                "capacidad" => $request->get("capacidad"),
            ]);
        } catch (Exception $e) {
            return response()->json(["message" => "error", "data" => $e->getMessage()], 400);
        }
        return response()->json(["message" => "se ha guardado el avion", "data" => $avion]);
    }

    function vuelos(Aviones $aviones)
    {
        $vuelos=$aviones->vuelos;
        return response()->json(["message" => null, "date" => $vuelos], 200);
    }
}
