<?php

namespace Database\Seeders;

use App\Models\Actualite;
use App\Models\Article;
use App\Models\Fournisseur;
use App\Models\Page;
use App\Models\Site;
use App\Models\Transporteur;
use App\Models\TypeCapteur;
use App\Models\User;
use Illuminate\Database\Seeder;

class VemDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilisateurs par rôle (mot de passe : "password")
        $comptes = [
            ['name' => 'Thomas Vidal', 'email' => 'admin@vem.fr', 'role' => 'Administrateur'],
            ['name' => 'Jean-Baptiste Maurin', 'email' => 'direction@vem.fr', 'role' => 'Direction'],
            ['name' => 'Lucien Perrier', 'email' => 'chef.site@vem.fr', 'role' => 'Chef de site'],
            ['name' => 'Sophie Nguyen', 'email' => 'chef.service@vem.fr', 'role' => 'Chef de service'],
            ['name' => 'Marc Operateur', 'email' => 'technicien@vem.fr', 'role' => 'Technicien'],
            ['name' => 'Claire Logistique', 'email' => 'logistique@vem.fr', 'role' => 'Logistique'],
            ['name' => 'Dr. Isabelle Morel', 'email' => 'chercheur@vem.fr', 'role' => 'Chercheur'],
            ['name' => 'Partenaire UGA', 'email' => 'partenaire@uga.fr', 'role' => 'Partenaire'],
        ];

        foreach ($comptes as $c) {
            $user = User::firstOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => 'password',
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$c['role']]);
        }

        // 2. Sites VEM
        Site::firstOrCreate(['nom' => 'Siège social Valence'], ['type' => 'siege', 'adresse' => 'Zone Artisanale, 26000 Valence']);
        Site::firstOrCreate(['nom' => 'Site pilote Vercors'], ['type' => 'extraction', 'adresse' => 'Massif du Vercors, 26420 La Chapelle-en-Vercors']);
        Site::firstOrCreate(['nom' => 'Laboratoire UGA Grenoble'], ['type' => 'laboratoire', 'adresse' => 'Domaine Universitaire, 38400 Saint-Martin-d\'Hères']);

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
                'contenu' => "Fondée en 2024 à Valence, Vercorium Extraction & Modélisation (VEM) explore et valorise le vercorium, un minerai inédit découvert dans le massif du Vercors aux propriétés électrochimiques remarquables pour les batteries et alliages aéronautiques."
            ]
        );
        Page::firstOrCreate(
            ['slug' => 'activites'],
            [
                'titre' => 'Nos activités',
                'contenu' => "VEM articule ses activités autour de trois pôles : l'extraction expérimentale responsable dans le Vercors, la logistique sécurisée des échantillons et la modélisation scientifique en partenariat avec l'Université Grenoble Alpes (UGA)."
            ]
        );
        Page::firstOrCreate(
            ['slug' => 'equipe'],
            [
                'titre' => 'Notre équipe',
                'contenu' => "Dirigée par Jean-Baptiste Maurin, Dr. Isabelle Morel et Marc Delaunay, VEM réunit une trentaine de géologues, opérateurs de terrain, data scientists et ingénieurs."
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
    }
}
