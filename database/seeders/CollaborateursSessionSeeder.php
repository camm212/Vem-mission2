<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CollaborateursSessionSeeder extends Seeder
{
    public function run(): void
    {
        // Réinitialiser le cache Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Création des permissions granulaires ERP
        $permissions = [
            // Module Utilisateurs
            'users.view',
            'users.manage',
            // Module Stocks
            'stocks.view',
            'stocks.manage',
            // Module Achats
            'achats.view',
            'achats.create',
            'achats.validate',
            'achats.receive',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // 2. Création des rôles et attribution des permissions par métier
        $roleAdmin = Role::firstOrCreate(['name' => 'Administrateur']);
        $roleAdmin->syncPermissions(Permission::all());

        $roleDirection = Role::firstOrCreate(['name' => 'Direction']);
        $roleDirection->givePermissionTo([
            'users.view',
            'stocks.view',
            'achats.view',
            'achats.validate',
        ]);

        $roleChef = Role::firstOrCreate(['name' => 'Chef de service']);
        $roleChef->givePermissionTo([
            'users.view',
            'users.manage',
            'stocks.view',
            'stocks.manage',
            'achats.view',
            'achats.create',
            'achats.validate',
        ]);

        $roleMagasinier = Role::firstOrCreate(['name' => 'Magasinier']);
        $roleMagasinier->givePermissionTo([
            'stocks.view',
            'stocks.manage',
            'achats.view',
            'achats.create',
            'achats.receive',
        ]);

        $roleTechnicien = Role::firstOrCreate(['name' => 'Technicien']);
        $roleTechnicien->givePermissionTo([
            'stocks.view',
            'achats.view',
            'achats.create',
        ]);

        $rolePartenaire = Role::firstOrCreate(['name' => 'Partenaire']);
        // Le partenaire UGA n'a accès qu'aux modules scientifiques autorisés (pas aux stocks/achats/RH)

        // 3. Sites
        $siteValence = Site::firstOrCreate(['nom' => 'Siège & Entrepôt Valence'], ['type' => 'siege']);
        $siteVercors = Site::firstOrCreate(['nom' => 'Puits Pilote Vercors'], ['type' => 'extraction']);
        $siteGrenoble = Site::firstOrCreate(['nom' => 'Laboratoire UGA Grenoble'], ['type' => 'laboratoire']);

        // 4. Configuration différenciée des 10 collaborateurs (mot de passe : password)
        $comptes = [
            [
                'email' => 'admin@vem.fr',
                'name' => 'Thomas Vidal',
                'matricule' => 'VEM-2026-010',
                'poste' => 'Administrateur Système ERP',
                'site_id' => $siteValence->id,
                'plafond_validation_achat' => 50000.00,
                'actif' => true,
                'role' => $roleAdmin->name,
            ],
            [
                'email' => 'admin@vercorium.fr',
                'name' => 'Claire Moreau',
                'matricule' => 'VEM-2026-001',
                'poste' => 'Directrice des Opérations',
                'site_id' => $siteValence->id,
                'plafond_validation_achat' => 50000.00,
                'actif' => true,
                'role' => $roleAdmin->name,
            ],
            [
                'email' => 'direction@vem.fr',
                'name' => 'Jean-Baptiste Maurin',
                'matricule' => 'VEM-2026-005',
                'poste' => 'Direction Générale',
                'site_id' => $siteValence->id,
                'plafond_validation_achat' => 100000.00,
                'actif' => true,
                'role' => $roleDirection->name,
            ],
            [
                'email' => 'chef.service@vem.fr',
                'name' => 'Sophie Nguyen',
                'matricule' => 'VEM-2026-009',
                'poste' => 'Cheffe de Service Technique',
                'site_id' => $siteGrenoble->id,
                'plafond_validation_achat' => 8000.00,
                'actif' => true,
                'role' => $roleChef->name,
            ],
            [
                'email' => 'chef.site@vem.fr',
                'name' => 'Lucien Perrier',
                'matricule' => 'VEM-2026-006',
                'poste' => 'Chef de Site Exploitation',
                'site_id' => $siteVercors->id,
                'plafond_validation_achat' => 5000.00,
                'actif' => true,
                'role' => $roleChef->name,
            ],
            [
                'email' => 'logistique@vem.fr',
                'name' => 'Claire Logistique',
                'matricule' => 'VEM-2026-002',
                'poste' => 'Chargée Logistique & Approvisionnement',
                'site_id' => $siteValence->id,
                'plafond_validation_achat' => 2500.00,
                'actif' => true,
                'role' => $roleMagasinier->name,
            ],
            [
                'email' => 'stock@vercorium.fr',
                'name' => 'Lucas Perrin',
                'matricule' => 'VEM-2026-004',
                'poste' => 'Responsable Logistique & Stocks',
                'site_id' => $siteVercors->id,
                'plafond_validation_achat' => 1500.00,
                'actif' => true,
                'role' => $roleMagasinier->name,
            ],
            [
                'email' => 'chercheur@vem.fr',
                'name' => 'Dr. Isabelle Morel',
                'matricule' => 'VEM-2026-003',
                'poste' => 'Chercheuse Géosciences & Capteurs',
                'site_id' => $siteGrenoble->id,
                'plafond_validation_achat' => 0.00,
                'actif' => true,
                'role' => $roleTechnicien->name,
            ],
            [
                'email' => 'technicien@vem.fr',
                'name' => 'Marc Operateur',
                'matricule' => 'VEM-2026-007',
                'poste' => 'Opérateur Forage & Terrain',
                'site_id' => $siteVercors->id,
                'plafond_validation_achat' => 0.00,
                'actif' => true,
                'role' => $roleTechnicien->name,
            ],
            [
                'email' => 'partenaire@uga.fr',
                'name' => 'Partenaire UGA',
                'matricule' => 'VEM-2026-008',
                'poste' => 'Partenaire Scientifique UGA',
                'site_id' => $siteGrenoble->id,
                'plafond_validation_achat' => 0.00,
                'actif' => true,
                'role' => $rolePartenaire->name,
            ],
        ];

        foreach ($comptes as $data) {
            $roleName = $data['role'];
            unset($data['role']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                ])
            );

            $user->syncRoles([$roleName]);
        }
    }
}
