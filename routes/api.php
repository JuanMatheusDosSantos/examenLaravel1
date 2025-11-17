<?php

use App\Http\Controllers\AeropuertosController;
use App\Http\Controllers\AvionesController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\PilotosController;
use App\Http\Controllers\VuelosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(ClientesController::class)->group(function (){

});
Route::controller(AeropuertosController::class)->group(function (){
    Route::get('aeropuertos', 'index');
    Route::post("aeropuerto","store");

    Route::get("aeropuerto/{aeropuerto}","show");
    Route::get("aeropuerto/{aeropuerto}/vuelosdestino","destino");
});
Route::controller(AvionesController::class)->group(function (){
    Route::post("avion","store");
    Route::get("avion/{avion}/vuelos","vuelos");
});

Route::controller(VuelosController::class)->group(function(){
    Route::post("vuelo","store");
    Route::get("vuelo/{vuelo}","show");


    Route::get("vuelo/{vuelo}/avion","show_avion");
});

Route::controller(ClientesController::class)->group(function(){
    Route::post("cliente","store");
    Route::get("cliente/{cliente}","show");
});
Route::controller(PilotosController::class)->group(function(){
    Route::post("piloto","store");
    Route::get("piloto/{piloto}","show");
});
