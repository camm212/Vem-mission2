<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'matricule')) {
                $table->string('matricule')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'poste')) {
                $table->string('poste')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'site_id')) {
                $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete()->after('poste');
            }
            if (!Schema::hasColumn('users', 'plafond_validation_achat')) {
                $table->decimal('plafond_validation_achat', 10, 2)->default(0)->after('site_id');
            }
            if (!Schema::hasColumn('users', 'actif')) {
                $table->boolean('actif')->default(true)->after('plafond_validation_achat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropColumn(['matricule', 'poste', 'site_id', 'plafond_validation_achat', 'actif']);
        });
    }
};
