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
        Schema::create('types_capteur', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                   // vibrations, humidité, température...
            $table->string('unite')->nullable();     // Hz, %, °C...
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('types_capteur');
    }
};
