<?php

namespace App\Http\Controllers;

use App\Models\Vuelos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VuelosController extends Controller
{
    function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            "avion_id" => "required|int",
            "hora_salida" => "required|date_format:H:i",
            "fecha_salida" => "required|date",
            "hora_llegada" => "required|date_format:H:i",
            "fecha_llegada" => "required|date",
            "aeropuerto_origen_id" => "required|int",
            "aeropuerto_destino_id" => "required|int",
            "piloto_id" => "required|int"
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $avion = Vuelos::create([
                "avion_id" => $request->get("avion_id"),
                "hora_salida" => $request->get("hora_salida"),
                "fecha_salida" => $request->get("fecha_salida"),
                "hora_llegada" => $request->get("hora_llegada"),
                "fecha_llegada" => $request->get("fecha_llegada"),
                "aeropuerto_origen_id" => $request->get("aeropuerto_origen_id"),
                "aeropuerto_destino_id" => $request->get("aeropuerto_destino_id"),
                "piloto_id" => $request->get("piloto_id"),
            ]);
        } catch (Exception $e) {
            return response()->json(["message" => "error", "data" => $e->getMessage()], 400);
        }
        return response()->json(["message" => "se ha guardado el vuelo", "data" => $avion]);
    }

    function show($id)
    {
        $vuelo = Vuelos::findOrFail($id);
        if (!$vuelo) {
            return response()->json(["message" => "error", "data" => $vuelo], 400);
        }
        return response()->json(["message" => null, "data" => $vuelo]);
    }
    function show_avion(Vuelos $vuelos){
        $avion= $vuelos->avion;

        return response()->json(["message" => null, "data" => $avion]);
    }
}
