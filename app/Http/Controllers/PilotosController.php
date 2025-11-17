<?php

namespace App\Http\Controllers;

use App\Models\Pilotos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PilotosController extends Controller
{
    function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            "nombre" => "required|string|max:255",
            "licencia" => "required|string|max:255",
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $avion = Pilotos::create([
                "nombre" => $request->get("nombre"),
                "licencia" => $request->get("licencia"),
            ]);
        } catch (Exception $e) {
            return response()->json(["message" => "error", "data" => $e->getMessage()], 400);
        }
        return response()->json(["message" => "se ha guardado el vuelo", "data" => $avion]);
    }
    function show($id)
    {
        $piloto = Pilotos::findOrFail($id);
        if (!$piloto) {
            return response()->json(["message" => "error", "data" => $piloto], 400);
        }
        return response()->json(["message" => null, "data" => $piloto]);
    }
}
