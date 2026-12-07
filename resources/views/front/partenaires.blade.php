@extends('front.layout')

@section('title', 'Nos partenaires — VEM')

@section('content')
    {{-- Bannière --}}
    <div style="background-color: var(--corail-900);" class="text-white py-12 border-b border-orange-950/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span style="background-color: var(--corail-saumon); color: #431407;"
                  class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                Écosystème & Collaborations
            </span>
            <h1 class="text-3xl font-bold">Nos partenaires</h1>
            <p style="color: var(--corail-saumon-clair);" class="text-sm mt-2 max-w-2xl">
                VEM collabore avec des laboratoires universitaires, des acteurs industriels et des collectivités pour structurer une filière responsable autour du vercorium.
            </p>
        </div>
    </div>

    {{-- Liste des partenaires --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        @php
            $partenaires = [
                [
                    'categorie' => 'Recherche & Modélisation',
                    'logo' => 'images/partenaires/uga.jpg',
                    'nom' => 'Université Grenoble Alpes',
                    'lieu' => 'Saint-Martin-d\'Hères (Isère)',
                    'role' => 'Partenaire scientifique principal pour la caractérisation cristalline, les tests électrochimiques et la modélisation des propriétés du vercorium.',
                ],
                [
                    'categorie' => 'Territoire & Environnement',
                    'logo' => 'images/partenaires/pnrv.jpg',
                    'nom' => 'Parc Naturel Régional du Vercors',
                    'lieu' => 'Lans-en-Vercors (Isère / Drôme)',
                    'role' => 'Accompagnement réglementaire, suivi de la biodiversité et validation des protocoles de forage à faible impact environnemental.',
                ],
                [
                    'categorie' => 'Transition Énergétique',
                    'logo' => 'images/partenaires/ara-energie.jpg',
                    'nom' => 'Cluster Énergie Auvergne-Rhône-Alpes',
                    'lieu' => 'Valence & Lyon',
                    'role' => 'Soutien à l\'industrialisation de batteries nouvelle génération et mise en relation avec les équipementiers européens.',
                ],
                [
                    'categorie' => 'Télémétrie & IoT',
                    'logo' => 'images/partenaires/alpisense.jpg',
                    'nom' => 'AlpiSense Technologies',
                    'lieu' => 'Valence (Drôme)',
                    'role' => 'Fourniture et maintenance des capteurs environnementaux, sismiques et thermiques déployés sur les puits d\'extraction.',
                ],
                [
                    'categorie' => 'Logistique Sécurisée',
                    'logo' => 'images/partenaires/transdrome.jpg',
                    'nom' => 'TransDrôme Fret Spécialisé',
                    'lieu' => 'Portes-lès-Valence (Drôme)',
                    'role' => 'Acheminement tracé des carottes minérales entre le massif du Vercors, le siège de Valence et les laboratoires de Grenoble.',
                ],
                [
                    'categorie' => 'Collectivités Locales',
                    'logo' => 'images/partenaires/valence-romans.jpg',
                    'nom' => 'Valence Romans Agglo',
                    'lieu' => 'Valence (Drôme)',
                    'role' => 'Appui à l\'implantation du siège social, au développement économique local et à l\'accueil des équipes techniques.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partenaires as $partenaire)
                <div style="border-color: var(--corail-bord);"
                     class="bg-white border rounded-xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <span style="background-color: #ffedd5; color: var(--corail-800);"
                                  class="text-xs font-semibold px-2.5 py-1 rounded">
                                {{ $partenaire['categorie'] }}
                            </span>
                        </div>

                        {{-- Zone logo --}}
                        <div style="border-color: var(--corail-bord);"
                             class="w-full h-36 bg-white border rounded-lg flex items-center justify-center p-4 mb-4 overflow-hidden">
                            <img src="{{ asset($partenaire['logo']) }}"
                                 alt="Logo {{ $partenaire['nom'] }}"
                                 class="max-h-full max-w-full object-contain">
                        </div>

                        <h2 class="text-lg font-bold text-gray-900">{{ $partenaire['nom'] }}</h2>
                        <p class="text-xs text-gray-400 mt-0.5 mb-3">{{ $partenaire['lieu'] }}</p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $partenaire['role'] }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-orange-100 flex items-center justify-between text-xs">
                        <span style="color: var(--corail-700);" class="font-semibold">Partenaire actif VEM</span>
                        <span class="text-gray-400">2024 – 2026</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Encart devenir partenaire --}}
        <div style="background-color: #fff1ec; border-color: var(--corail-bord);"
             class="border rounded-xl p-7 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div style="color: var(--corail-700);" class="text-xs font-bold uppercase tracking-wider mb-1">
                    Rejoindre l'écosystème VEM
                </div>
                <h2 class="text-xl font-bold text-gray-900">Vous souhaitez devenir partenaire scientifique ou industriel ?</h2>
                <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">
                    Laboratoires de recherche, industriels des matériaux ou acteurs de la transition énergétique : échangeons sur nos programmes d'expérimentation.
                </p>
            </div>
            <a href="{{ route('front.contact') }}"
               style="background-color: var(--corail-700); color: #ffffff;"
               class="hover:opacity-90 px-5 py-3 rounded-lg text-sm font-semibold whitespace-nowrap shrink-0">
                Prendre contact →
            </a>
        </div>
    </div>
@endsection
