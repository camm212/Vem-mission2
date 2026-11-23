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
        Schema::create('mouvements_minerai', function (Blueprint $table) {
            $table->id();
            $table->string('type');                          // extraction, transport, stockage
            $table->decimal('volume_tonnes', 8, 2);
            $table->string('origine');
            $table->string('destination')->nullable();
            $table->string('statut')->default('prevu');      // prevu, en_transit, livre
            $table->foreignId('transporteur_id')->nullable()->constrained('transporteurs');
            $table->foreignId('user_id')->constrained('users');
            $table->date('date_mouvement');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_minerai');
    }
};
