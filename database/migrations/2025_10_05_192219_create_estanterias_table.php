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
        Schema::create('estanterias', function (Blueprint $table) {
        $table->id();
        $table->integer('numero_estanteria'); // Corregido de 'interger' a 'integer'
        $table->string('lado_estanteria', 1);
        $table->integer('nivel_estanteria');    // Corregido de 'interger' a 'integer'
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estanterias');
    }
};
