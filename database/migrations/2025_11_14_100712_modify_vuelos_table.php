<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vuelos', function (Blueprint $table) {
            $table->bigInteger("aeropuerto_origen_id")->unsigned();
            $table->bigInteger("aeropuerto_destino_id")->unsigned();
            $table->bigInteger("piloto_id")->unsigned();
            $table->foreign("aeropuerto_origen_id")
                ->references("id")
                ->on("aeropuertos");
            $table->foreign("aeropuerto_destino_id")
                ->references("id")
                ->on("aeropuertos");
            $table->foreign("piloto_id")
                ->references("id")
                ->on("pilotos");
            $table->foreign("avion_id")
                ->references("id")
                ->on("aviones");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
