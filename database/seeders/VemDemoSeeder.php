<?php

namespace Database\Seeders;

use App\Models\Actualite;
use App\Models\Article;
use App\Models\Fournisseur;
use App\Models\Page;
use App\Models\RapportEnvironnemental;
use App\Models\Site;
use App\Models\Transporteur;
use App\Models\TypeCapteur;
use App\Models\User;
use Illuminate\Database\Seeder;

class VemDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sites VEM
        $siteValence = Site::firstOrCreate(
            ['nom' => 'Siège social Valence'],
            ['type' => 'siege', 'adresse' => 'Zone Artisanale, 26000 Valence']
        );
        $siteVercors = Site::firstOrCreate(
            ['nom' => 'Site pilote Vercors'],
            ['type' => 'extraction', 'adresse' => 'Massif du Vercors, 26420 La Chapelle-en-Vercors']
        );
        $siteGrenoble = Site::firstOrCreate(
            ['nom' => 'Laboratoire UGA Grenoble'],
            ['type' => 'laboratoire', 'adresse' => 'Domaine Universitaire, 38400 Saint-Martin-d\'Hères']
        );

        // 2. Utilisateurs officiels VEM par rôle (mot de passe : "password")
        $comptes = [
            // Pôle Informatique & Sécurité (Siège Valence)
            ['name' => 'Thomas Vidal', 'email' => 'admin@vem.fr', 'role' => 'Administrateur', 'site_id' => $siteValence->id],
            ['name' => 'Fared Boukili', 'email' => 'f.boukili@vem.fr', 'role' => 'Technicien', 'site_id' => $siteValence->id],
            ['name' => 'Manon Riousset', 'email' => 'm.riousset@vem.fr', 'role' => 'Technicien', 'site_id' => $siteValence->id],
            ['name' => 'Julie Chan', 'email' => 'j.chan@vem.fr', 'role' => 'Technicien', 'site_id' => $siteValence->id],
            ['name' => 'Adel Mandouri', 'email' => 'a.mandouri@vem.fr', 'role' => 'Technicien', 'site_id' => $siteValence->id],

            // Pôle Direction & Administration (Siège Valence)
            ['name' => 'Jean-Baptiste Maurin', 'email' => 'direction@vem.fr', 'role' => 'Direction', 'site_id' => $siteValence->id],
            ['name' => 'Claire Dubois', 'email' => 'c.dubois@vem.fr', 'role' => 'Direction', 'site_id' => $siteValence->id],
            ['name' => 'Lucas Martin', 'email' => 'l.martin@vem.fr', 'role' => 'Direction', 'site_id' => $siteValence->id],
            ['name' => 'Marc Delaunay', 'email' => 'logistique@vem.fr', 'role' => 'Logistique', 'site_id' => $siteValence->id],

            // Pôle Exploitation Minière (Site pilote Vercors)
            ['name' => 'Lucien Perrier', 'email' => 'chef.site@vem.fr', 'role' => 'Chef de site', 'site_id' => $siteVercors->id],

            // Pôle Données & Recherche (Laboratoire UGA Grenoble)
            ['name' => 'Sophie Nguyen', 'email' => 'chef.service@vem.fr', 'role' => 'Chef de service', 'site_id' => $siteGrenoble->id],
            ['name' => 'Dr. Isabelle Morel', 'email' => 'chercheur@vem.fr', 'role' => 'Chercheur', 'site_id' => $siteGrenoble->id],

            // Externe (Partenaire UGA)
            ['name' => 'Partenaire UGA', 'email' => 'partenaire@uga.fr', 'role' => 'Partenaire', 'site_id' => $siteGrenoble->id],
        ];

        foreach ($comptes as $c) {
            $user = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => 'password',
                    'site_id' => $c['site_id'],
                    'actif' => true,
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$c['role']]);
        }

        // 3. Types de capteurs
        TypeCapteur::firstOrCreate(['nom' => 'Vibrations'], ['unite' => 'Hz']);
        TypeCapteur::firstOrCreate(['nom' => 'Humidité'], ['unite' => '%']);
        TypeCapteur::firstOrCreate(['nom' => 'Température'], ['unite' => '°C']);
        TypeCapteur::firstOrCreate(['nom' => 'Profondeur'], ['unite' => 'm']);

        // 4. Transporteurs & Fournisseurs
        Transporteur::firstOrCreate(['nom' => 'Transports Vercors Express'], ['telephone' => '04 75 00 11 22', 'email' => 'contact@vercors-express.fr']);
        Fournisseur::firstOrCreate(['nom' => 'Forage & Matériel Alpin'], ['telephone' => '04 76 33 44 55', 'email' => 'commandes@fma-pro.fr']);

        // 5. Articles de stock (dont un en alerte seuil bas)
        Article::firstOrCreate(['reference' => 'FOR-001'], ['nom' => 'Tête de forage diamantée 120mm', 'categorie' => 'piece', 'quantite' => 2, 'seuil_alerte' => 3]);
        Article::firstOrCreate(['reference' => 'CAP-014'], ['nom' => 'Sonde capteur vibrations IoT', 'categorie' => 'materiel', 'quantite' => 8, 'seuil_alerte' => 4]);
        Article::firstOrCreate(['reference' => 'OUT-007'], ['nom' => 'Clé dynamométrique industrielle', 'categorie' => 'outil', 'quantite' => 5, 'seuil_alerte' => 2]);

        // 6. Pages institutionnelles Front-Office
        Page::firstOrCreate(
            ['slug' => 'presentation'],
            [
                'titre' => 'Présentation de VEM',
                'contenu' => "Fondée en février 2024 à Valence par Jean-Baptiste Maurin, Dr. Isabelle Morel et Marc Delaunay, Vercorium Extraction & Modélisation (VEM) explore et valorise le vercorium, un minerai inédit découvert dans le massif du Vercors aux propriétés électrochimiques remarquables pour les batteries lithium-ion, les alliages aéronautiques et les semi-conducteurs."
            ]
        );
        Page::firstOrCreate(
            ['slug' => 'activites'],
            [
                'titre' => 'Nos activités',
                'contenu' => "VEM articule ses activités autour de trois sites complémentaires : le siège administratif à Valence, le site pilote d'extraction et de forage instrumenté dans le massif du Vercors, et le laboratoire de modélisation scientifique en partenariat avec l'Université Grenoble Alpes (UGA)."
            ]
        );
        Page::firstOrCreate(
            ['slug' => 'equipe'],
            [
                'titre' => 'Notre équipe',
                'contenu' => "Dirigée par Jean-Baptiste Maurin, Dr. Isabelle Morel et Marc Delaunay, VEM réunit 28 collaborateurs répartis entre la direction, l'exploitation minière du Vercors, la recherche à Grenoble et le pôle informatique et sécurité."
            ]
        );

        // 7. Actualité de démonstration
        $admin = User::where('email', 'admin@vem.fr')->first();
        if ($admin) {
            Actualite::firstOrCreate(
                ['titre' => 'Lancement de la plateforme numérique VEM'],
                [
                    'contenu' => 'VEM déploie son nouveau portail centralisé pour le suivi des campagnes de forage, la traçabilité logistique et la transparence environnementale.',
                    'auteur_id' => $admin->id,
                    'publie_at' => now(),
                ]
            );
        }

        // 8. Rapports environnementaux périodiques de démonstration
        RapportEnvironnemental::firstOrCreate(
            ['titre' => 'Bilan hydrogéologique et vibratoire — Q3 2026'],
            ['type' => 'trimestriel', 'periode' => 'Juillet - Septembre', 'annee' => 2026, 'fichier' => null]
        );
        RapportEnvironnemental::firstOrCreate(
            ['titre' => 'Suivi environnemental site pilote Vercors — Novembre 2026'],
            ['type' => 'mensuel', 'periode' => 'Novembre', 'annee' => 2026, 'fichier' => null]
        );
    }
}
