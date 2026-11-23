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
        Schema::create('bons_transport', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mouvement_id')->constrained('mouvements_minerai')->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->timestamp('genere_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bons_transport');
    }
};
