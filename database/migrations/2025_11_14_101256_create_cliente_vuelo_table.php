<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cliente_vuelo', function (Blueprint $table) {
            $table->primary(["cliente_id","vuelo_id"]);
            $table->bigInteger("cliente_id")->unsigned();
            $table->bigInteger("vuelo_id")->unsigned();
            $table->integer("asiento");
            $table->timestamps();
            $table->foreign("cliente_id")
                ->references("id")
                ->on("clientes");
            $table->foreign("vuelo_id")
                ->references("id")
                ->on("vuelos");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_vuelo');
    }
};
