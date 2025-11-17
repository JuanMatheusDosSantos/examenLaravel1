<?php

namespace App\Http\Controllers;

use App\Models\Aeropuertos;
use App\Models\Vuelos;
use Exception;
use Illuminate\Http\Request;
use Illuminate\support\facades\Validator;

class AeropuertosController extends Controller
{
    function index()
    {
        $aeroports = Aeropuertos::all();
        return response()->json(["message" => null, "data" => $aeroports]);
    }

    function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "codigoAeropuerto" => "required|string|max:255",
            "localidad" => "required|string|max:255",
            "nombre" => "required|string|max:255",
            "pais" => "required|string|max:255"
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $codAero = Aeropuertos::find($request->get("codigoAeropuerto"));
            if ($codAero) {
                return response()->json(["message" => "ese aeropuerto ya existe", "data" => null], 400);
            }
            $aeropuerto = Aeropuertos::create([
                "codigoAeropuerto" => $request->get("codigoAeropuerto"),
                "localidad" => $request->get("localidad"),
                "nombre" => $request->get("nombre"),
                "pais" => $request->get("pais"),
            ]);
        } catch (Exception $e) {
            return response()->json(["message" => "error", "data" => $e->getMessage()], 400);
        }
        return response()->json(["message" => "se ha guardado el aeropuerto", "data" => $aeropuerto]);
    }
    function show($id)
    {
        $aeropuerto = Aeropuertos::findOrFail($id);
        if (!$aeropuerto) {
            return response()->json(["message" => "error", "data" => $aeropuerto], 400);
        }
        return response()->json(["message" => null, "data" => $aeropuerto]);
    }

    function destino(Aeropuertos $aeropuerto)
    {
        $llegada=$aeropuerto->vuelos;

        return response()->json(["message"=>null,"data"=>$llegada],200);
    }
}
