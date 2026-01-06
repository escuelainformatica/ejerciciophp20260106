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
        Schema::create('paises', function (Blueprint $table) {
            $table->id("idpais");
            $table->string('nombre');
            $table->timestamps();
        });
        Schema::create('ciudades', function (Blueprint $table) {
            $table->id("idciudad");
            $table->string('nombre');
            $table->integer("paises"); //$table->foreignId('paises')->constrained("paises","idpais"); 
            //$table->integer('');
            $table->timestamps();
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
