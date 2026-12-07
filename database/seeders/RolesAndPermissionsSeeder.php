<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Vider le cache des permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Définition des permissions
        $permissions = [
            // Utilisateurs
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Relevés de forage
            'releves.view',
            'releves.create',
            'releves.edit',
            'releves.delete',

            // Capteurs
            'capteurs.view',
            'capteurs.manage',

            // Stocks
            'stocks.view',
            'stocks.manage',

            // Fournisseurs et commandes
            'fournisseurs.view',
            'fournisseurs.manage',
            'commandes.view',
            'commandes.manage',

            // Transport du minerai
            'transports.view',
            'transports.manage',

            // Actualités
            'actualites.view',
            'actualites.manage',

            // Rapports environnementaux
            'rapports.view',
            'rapports.manage',

            // Messages de contact
            'contacts.view',
            'contacts.manage',

            // Pages institutionnelles
            'pages.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // 2. Définition des rôles
        $roles = [
            'Administrateur',
            'Direction',
            'Chef de site',
            'Chef de service',
            'Technicien',
            'Logistique',
            'Chercheur',
            'Partenaire',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // 3. Attribution des permissions

        // Administrateur : toutes les permissions
        Role::findByName('Administrateur', 'web')
            ->syncPermissions($permissions);

        // Direction : consultation générale
        Role::findByName('Direction', 'web')
            ->syncPermissions([
                'users.view',
                'releves.view',
                'capteurs.view',
                'stocks.view',
                'fournisseurs.view',
                'commandes.view',
                'transports.view',
                'actualites.view',
                'rapports.view',
                'contacts.view',
            ]);

        // Chef de site
        Role::findByName('Chef de site', 'web')
            ->syncPermissions([
                'releves.view',
                'releves.create',
                'releves.edit',
                'capteurs.view',
                'capteurs.manage',
                'stocks.view',
            ]);

        // Chef de service
        Role::findByName('Chef de service', 'web')
            ->syncPermissions([
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
            ]);

        // Technicien
        Role::findByName('Technicien', 'web')
            ->syncPermissions([
                'releves.view',
                'releves.create',
                'releves.edit',
                'capteurs.view',
                'stocks.view',
                'stocks.manage',
            ]);

        // Logistique
        Role::findByName('Logistique', 'web')
            ->syncPermissions([
                'releves.view',
                'stocks.view',
                'stocks.manage',
                'fournisseurs.view',
                'fournisseurs.manage',
                'commandes.view',
                'commandes.manage',
                'transports.view',
                'transports.manage',
            ]);

        // Chercheur
        Role::findByName('Chercheur', 'web')
            ->syncPermissions([
                'releves.view',
                'capteurs.view',
                'rapports.view',
            ]);

        // Partenaire
        Role::findByName('Partenaire', 'web')
            ->syncPermissions([
                'actualites.view',
                'rapports.view',
            ]);

        // Vider à nouveau le cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
