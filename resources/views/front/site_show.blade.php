@extends('front.layout')

@section('title', $site->nom . ' — VEM')

@section('content')
    @php
        $details = match($site->type) {
            'siege' => [
                'role' => 'Direction générale, services administratifs, logistique centrale et système d\'information',
                'effectif' => '45 collaborateurs (direction, RH, finance, achats, informatique)',
                'description' => 'Situé dans la zone artisanale de Valence, le siège social coordonne l\'ensemble des activités de VEM, le suivi des commandes fournisseurs, la planification des transports et l\'administration des systèmes d\'information.',
                'equipements' => ['Centre de pilotage logistique', 'Serveurs applicatifs et supervision réseau', 'Salle de réunion partenaires et investisseurs'],
            ],
            'extraction' => [
                'role' => 'Forages exploratoires, extraction pilote et surveillance environnementale continue',
                'effectif' => '40 collaborateurs (géologues, chefs de site, techniciens de forage, agents logistiques)',
                'description' => 'Implanté dans le massif du Vercors, ce site pilote réalise les prélèvements de roche vercorifère. Chaque forage est instrumenté par des capteurs mesurant en continu les vibrations, l\'humidité et la température.',
                'equipements' => ['Foreuse exploratoire instrumentée', 'Réseau de capteurs géotechniques et environnementaux', 'Zone de conditionnement sécurisée avant expédition'],
            ],
            default => [
                'role' => 'Analyse physico-chimique, modélisation et recherche appliquée',
                'effectif' => '25 chercheurs et ingénieurs en partenariat avec l\'Université Grenoble Alpes (UGA)',
                'description' => 'Installé sur le domaine universitaire de Grenoble, le pôle modélisation caractérise la pureté des échantillons extraits dans le Vercors et développe des prototypes de matériaux pour batteries et alliages.',
                'equipements' => ['Spectromètres d\'analyse minérale', 'Bancs d\'essais électrochimiques', 'Cluster de modélisation moléculaire'],
            ],
        };
    @endphp

    <div class="bg-purple-900 text-white py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('front.sites') }}" class="text-xs text-purple-300 hover:text-white">
                ← Retour à la liste des sites
            </a>
            <div class="mt-3 flex items-center gap-3">
                <span class="bg-purple-700 text-purple-100 text-xs font-semibold px-2.5 py-1 rounded capitalize">
                    {{ $site->type }}
                </span>
                <span class="text-sm text-purple-200">{{ $site->adresse }}</span>
            </div>
            <h1 class="text-3xl font-bold mt-2">{{ $site->nom }}</h1>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        @php
            $imageSite = match($site->type) {
                'siege' => 'images/sites/valence.jpg',
                'extraction' => 'images/sites/vercors.jpg',
                default => 'images/sites/grenoble.jpg',
            };
        @endphp
        <div class="rounded-lg overflow-hidden border border-gray-200 shadow-sm max-h-96">
            <img src="{{ asset($imageSite) }}" alt="{{ $site->nom }}" class="w-full h-80 sm:h-96 object-cover">
        </div>
        <div class="bg-white p-8 rounded-lg border border-gray-200 space-y-6">
            <div>
                <h2 class="text-sm font-bold uppercase text-purple-800 tracking-wider">Mission principale</h2>
                <p class="text-base font-medium text-gray-900 mt-1">{{ $details['role'] }}</p>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase text-purple-800 tracking-wider">Présentation du site</h2>
                <p class="text-sm text-gray-600 leading-relaxed mt-1">{{ $details['description'] }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-2">Équipes mobilisées</h3>
                    <p class="text-sm text-gray-600">{{ $details['effectif'] }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-2">Infrastructures clés</h3>
                    <ul class="text-sm text-gray-600 list-disc list-inside space-y-1">
                        @foreach($details['equipements'] as $eq)
                            <li>{{ $eq }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Navigation vers les autres sites --}}
        <div>
            <h3 class="text-base font-bold text-gray-900 mb-4">Nos autres implantations</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($autresSites as $autre)
                    <a href="{{ route('front.sites.show', $autre) }}" class="bg-white p-4 rounded-lg border border-gray-200 hover:border-purple-500 transition flex justify-between items-center">
                        <div>
                            <div class="font-semibold text-gray-900 text-sm">{{ $autre->nom }}</div>
                            <div class="text-xs text-gray-500">{{ $autre->adresse }}</div>
                        </div>
                        <span class="text-purple-700 text-sm font-semibold">Voir →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
