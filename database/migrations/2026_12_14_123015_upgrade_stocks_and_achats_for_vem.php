<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Enrichir articles (prix unitaire, unité, emplacement, site)
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'unite')) {
                $table->string('unite')->default('unité')->after('categorie');
            }
            if (!Schema::hasColumn('articles', 'prix_unitaire_ht')) {
                $table->decimal('prix_unitaire_ht', 10, 2)->default(0)->after('seuil_alerte');
            }
            if (!Schema::hasColumn('articles', 'emplacement')) {
                $table->string('emplacement')->nullable()->after('prix_unitaire_ht');
            }
            if (!Schema::hasColumn('articles', 'site_id')) {
                $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete()->after('emplacement');
            }
        });

        // 2. Relier mouvements_stock à une commande fournisseur (traçabilité)
        Schema::table('mouvements_stock', function (Blueprint $table) {
            if (!Schema::hasColumn('mouvements_stock', 'commande_fournisseur_id')) {
                $table->foreignId('commande_fournisseur_id')->nullable()->constrained('commandes_fournisseurs')->nullOnDelete()->after('user_id');
            }
        });

        // 3. Enrichir commandes_fournisseurs (numéro, valideur, site destination, notes)
        Schema::table('commandes_fournisseurs', function (Blueprint $table) {
            if (!Schema::hasColumn('commandes_fournisseurs', 'numero')) {
                $table->string('numero')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('commandes_fournisseurs', 'valideur_id')) {
                $table->foreignId('valideur_id')->nullable()->constrained('users')->nullOnDelete()->after('user_id');
            }
            if (!Schema::hasColumn('commandes_fournisseurs', 'site_id')) {
                $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete()->after('fournisseur_id');
            }
            if (!Schema::hasColumn('commandes_fournisseurs', 'notes')) {
                $table->text('notes')->nullable()->after('date_reception');
            }
        });
    }

    public function down(): void
    {
        Schema::table('commandes_fournisseurs', function (Blueprint $table) {
            $table->dropForeign(['valideur_id']);
            $table->dropForeign(['site_id']);
            $table->dropColumn(['numero', 'valideur_id', 'site_id', 'notes']);
        });

        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->dropForeign(['commande_fournisseur_id']);
            $table->dropColumn('commande_fournisseur_id');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['site_id']);
            $table->dropColumn(['unite', 'prix_unitaire_ht', 'emplacement', 'site_id']);
        });
    }
};
