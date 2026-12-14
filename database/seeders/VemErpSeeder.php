<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CommandeFournisseur;
use App\Models\Fournisseur;
use App\Models\LigneCommande;
use App\Models\MouvementStock;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class VemErpSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Permissions & Rôles
        $permStocks = Permission::firstOrCreate(['name' => 'stocks.view']);
        $roleAdmin = Role::firstOrCreate(['name' => 'Administrateur']);
        $roleChef = Role::firstOrCreate(['name' => 'Chef de service']);
        $roleMagasinier = Role::firstOrCreate(['name' => 'Magasinier']);

        $roleAdmin->givePermissionTo($permStocks);
        $roleChef->givePermissionTo($permStocks);
        $roleMagasinier->givePermissionTo($permStocks);

        // 2. Sites (si vides)
        $siteValence = Site::firstOrCreate(
            ['nom' => 'Siège & Entrepôt Valence'],
            ['type' => 'siege']
        );
        $siteVercors = Site::firstOrCreate(
            ['nom' => 'Puits Pilote Vercors'],
            ['type' => 'extraction']
        );
        $siteGrenoble = Site::firstOrCreate(
            ['nom' => 'Laboratoire UGA Grenoble'],
            ['type' => 'laboratoire']
        );

        // 3. Utilisateurs de démonstration
        $admin = User::firstOrCreate(
            ['email' => 'admin@vercorium.fr'],
            [
                'matricule' => 'VEM-2026-001',
                'name' => 'Claire Moreau',
                'password' => Hash::make('password'),
                'poste' => 'Directrice des Opérations',
                'site_id' => $siteValence->id,
                'plafond_validation_achat' => 50000,
                'actif' => true,
            ]
        );
        $admin->syncRoles([$roleAdmin]);

        $magasinier = User::firstOrCreate(
            ['email' => 'stock@vercorium.fr'],
            [
                'matricule' => 'VEM-2026-004',
                'name' => 'Lucas Perrin',
                'password' => Hash::make('password'),
                'poste' => 'Responsable Logistique & Stocks',
                'site_id' => $siteVercors->id,
                'plafond_validation_achat' => 1500,
                'actif' => true,
            ]
        );
        $magasinier->syncRoles([$roleMagasinier]);

        // 4. Fournisseurs
        $fourn1 = Fournisseur::firstOrCreate(
            ['nom' => 'AlpiSense Technologies'],
            ['email' => 'commandes@alpisense.fr', 'telephone' => '04 75 40 12 34']
        );
        $fourn2 = Fournisseur::firstOrCreate(
            ['nom' => 'Forage & Carottage Alpin'],
            ['email' => 'pro@forage-alpin.fr', 'telephone' => '04 76 88 90 11']
        );

        // 5. Articles en stock
        $art1 = Article::firstOrCreate(
            ['reference' => 'FOR-CAR-001'],
            [
                'nom' => 'Couronne diamantée Ø85mm haute densité',
                'categorie' => 'outil',
                'unite' => 'unité',
                'quantite' => 3,
                'seuil_alerte' => 5,
                'prix_unitaire_ht' => 420.00,
                'emplacement' => 'Allée A - Rack 2',
                'site_id' => $siteVercors->id,
            ]
        );

        $art2 = Article::firstOrCreate(
            ['reference' => 'IOT-SIS-014'],
            [
                'nom' => 'Capteur sismique triaxial LoRaWAN',
                'categorie' => 'materiel',
                'unite' => 'unité',
                'quantite' => 14,
                'seuil_alerte' => 4,
                'prix_unitaire_ht' => 680.00,
                'emplacement' => 'Armoire Sécurisée B1',
                'site_id' => $siteGrenoble->id,
            ]
        );

        $art3 = Article::firstOrCreate(
            ['reference' => 'EPI-CAS-008'],
            [
                'nom' => 'Casque chantier ventilé avec lampe frontale',
                'categorie' => 'materiel',
                'unite' => 'unité',
                'quantite' => 2,
                'seuil_alerte' => 6,
                'prix_unitaire_ht' => 65.00,
                'emplacement' => 'Vestiaire Technique',
                'site_id' => $siteValence->id,
            ]
        );

        // 6. Mouvements initiaux
        if (MouvementStock::count() === 0) {
            MouvementStock::create([
                'article_id' => $art2->id,
                'user_id' => $magasinier->id,
                'type' => 'entree',
                'quantite' => 14,
                'motif' => 'Dotation initiale laboratoire UGA',
            ]);
        }

        // 7. Commandes fournisseurs
        if (CommandeFournisseur::count() === 0) {
            $cmd1 = CommandeFournisseur::create([
                'numero' => 'CMD-2026-0001',
                'fournisseur_id' => $fourn2->id,
                'site_id' => $siteVercors->id,
                'user_id' => $magasinier->id,
                'valideur_id' => $admin->id,
                'statut' => 'commandee',
                'date_commande' => now()->subDays(3),
                'notes' => 'Réapprovisionnement urgence forage Vercors',
            ]);

            LigneCommande::create([
                'commande_id' => $cmd1->id,
                'article_id' => $art1->id,
                'quantite' => 6,
            ]);

            $cmd2 = CommandeFournisseur::create([
                'numero' => 'CMD-2026-0002',
                'fournisseur_id' => $fourn1->id,
                'site_id' => $siteGrenoble->id,
                'user_id' => $magasinier->id,
                'statut' => 'en_attente',
                'date_commande' => now(),
                'notes' => 'Extension réseau capteurs puits n°2',
            ]);

            LigneCommande::create([
                'commande_id' => $cmd2->id,
                'article_id' => $art2->id,
                'quantite' => 4,
            ]);
        }
    }
}
