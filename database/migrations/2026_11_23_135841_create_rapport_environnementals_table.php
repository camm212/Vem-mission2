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
        Schema::create('rapports_environnementaux', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('type');                          // mensuel, trimestriel
            $table->unsignedSmallInteger('annee');
            $table->string('periode');                       // "Janvier", "T1"...
            $table->string('fichier');                       // chemin du PDF
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapports_environnementaux');
    }
};
