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
        Schema::create('mesures_capteur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('releve_id')->constrained('releves_forage')->cascadeOnDelete();
            $table->foreignId('type_capteur_id')->constrained('types_capteur');
            $table->decimal('valeur', 12, 4);
            $table->timestamp('mesure_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesures_capteur');
    }
};
