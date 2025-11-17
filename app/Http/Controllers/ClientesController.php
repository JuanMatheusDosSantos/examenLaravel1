<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientesController extends Controller
{
    function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "nombre" => "required|string|max:255",
            "apellidos" => "required|string|max:255",
            "dni" => "required|string|max:11",
            "email" => "required|email"
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $avion = Clientes::create([
                "nombre" => $request->get("nombre"),
                "apellidos" => $request->get("apellidos"),
                "dni" => $request->get("dni"),
                "email" => $request->get("email"),
                "fecha_llegada" => $request->get("fecha_llegada")
            ]);
        } catch (Exception $e) {
            return response()->json(["message" => "error", "data" => $e->getMessage()], 400);
        }
        return response()->json(["message" => "se ha guardado el usuario", "data" => $avion]);
    }

    function show($id)
    {
        $clientes = Clientes::findOrFail($id);
        if (!$clientes) {
            return response()->json(["message" => "error", "data" => $clientes], 400);
        }
        return response()->json(["message" => null, "data" => $clientes]);
    }
}
