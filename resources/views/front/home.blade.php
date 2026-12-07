@extends('front.layout')

@section('title', 'Accueil — Vercorium Extraction & Modélisation')

@section('content')
    {{-- 1. CARROUSEL D'IMAGES DES EXTRACTIONS (Alpine.js) --}}
    <section x-data="{

                active: 0,
                slides: [
                    {
                        image: '{{ asset('images/accueil/extraction-1.jpg') }}',
                        tag: 'Site pilote du Vercors',
                        titre: 'Forage exploratoire en milieu alpin',
                        texte: 'Campagnes de prélèvement pilotées sous surveillance géotechnique et environnementale continue.'
                    },
                    {
                        image: '{{ asset('images/accueil/extraction-2.jpg') }}',
                        tag: 'Caractérisation minérale',
                        titre: 'Extraction de carottes de vercorium',
                        texte: 'Identification des veines cristallines de vercorium avant acheminement sécurisé vers Grenoble.'
                    },
                    {
                        image: '{{ asset('images/accueil/extraction-3.jpg') }}',
                        tag: 'Logistique & Télémétrie',
                        titre: 'Conditionnement et capteurs IoT',
                        texte: 'Chaque lot extrait est tracé et instrumenté pour mesurer vibrations, température et humidité.'
                    }
                ],

                init() {
                    setInterval(() => {
                        this.active = (this.active + 1) % this.slides.length;
                    }, 6000);
                }
             }"
             class="relative bg-purple-950 text-white overflow-hidden">

        <div class="relative h-[440px] sm:h-[520px] w-full">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="active === index"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="absolute inset-0">
                    <img :src="slide.image" :alt="slide.titre" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-950/90 via-purple-950/65 to-transparent"></div>

                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                        <div class="max-w-2xl">
                            <span class="inline-block bg-purple-600 text-white text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded mb-3"
                                  x-text="slide.tag"></span>
                            <h1 class="text-3xl sm:text-5xl font-bold leading-tight" x-text="slide.titre"></h1>
                            <p class="mt-4 text-purple-100 text-sm sm:text-base leading-relaxed" x-text="slide.texte"></p>

                            <div class="mt-7 flex flex-wrap gap-3">
                                <a href="{{ route('front.sites') }}"
                                   class="bg-white text-purple-950 hover:bg-purple-50 px-5 py-2.5 rounded font-semibold text-sm">
                                    Découvrir nos sites
                                </a>
                                <a href="{{ route('front.rapports') }}"
                                   class="border border-purple-300/60 hover:bg-purple-900/70 text-white px-5 py-2.5 rounded font-medium text-sm">
                                    Rapports environnementaux
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Boutons Précédent / Suivant --}}
            <button @click="active = (active - 1 + slides.length) % slides.length"
                    aria-label="Image précédente"
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-purple-950/70 hover:bg-purple-900 text-white w-10 h-10 rounded-full flex items-center justify-center border border-white/20">
                ‹
            </button>
            <button @click="active = (active + 1) % slides.length"
                    aria-label="Image suivante"
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-purple-950/70 hover:bg-purple-900 text-white w-10 h-10 rounded-full flex items-center justify-center border border-white/20">
                ›
            </button>

            {{-- Indicateurs (points) --}}
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="active = index"
                            :class="active === index ? 'bg-white w-7' : 'bg-white/40 w-2.5'"
                            class="h-2.5 rounded-full transition-all"></button>
                </template>
            </div>
        </div>
    </section>

    {{-- 2. PRÉSENTATION & ACTIVITÉS DE VEM --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-7 rounded-lg border border-gray-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-purple-700 tracking-wider mb-2">La société</div>
                <h2 class="text-xl font-bold text-gray-900 mb-3">
                    {{ $pages['presentation']->titre ?? 'Présentation de VEM' }}
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $pages['presentation']->contenu ?? 'Fondée en février 2024 à Valence par Jean-Baptiste Maurin, Dr. Isabelle Morel et Marc Delaunay, VEM explore et valorise le vercorium découvert dans le massif du Vercors.' }}
                </p>
            </div>

            <div class="bg-white p-7 rounded-lg border border-gray-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-purple-700 tracking-wider mb-2">Nos missions</div>
                <h2 class="text-xl font-bold text-gray-900 mb-3">
                    {{ $pages['activites']->titre ?? 'Nos activités' }}
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $pages['activites']->contenu ?? 'Nos opérations couvrent l\'extraction pilote dans le Vercors, l\'acheminement tracé des échantillons et la modélisation scientifique avec l\'Université Grenoble Alpes.' }}
                </p>
            </div>
        </div>
    </section>

    {{-- 3. PHOTO DE L'ÉQUIPE & PRÉSENTATION ORGANISATIONNELLE --}}
    <section class="bg-white border-y border-gray-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <div class="rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                        <img src="{{ asset('images/accueil/equipe-groupe.jpg') }}"
                             alt="Équipe Vercorium Extraction & Modélisation"
                             class="w-full h-72 sm:h-96 object-cover">
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-4">
                    <span class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-3 py-1 rounded">
                        Organisation humaine
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        {{ $pages['equipe']->titre ?? 'Une équipe pluridisciplinaire' }}
                    </h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $pages['equipe']->contenu ?? 'VEM rassemble des géologues, chefs de chantier, chercheurs en matériaux, data scientists, logisticiens et administrateurs systèmes répartis entre Valence, le Vercors et Grenoble.' }}
                    </p>
                    <ul class="text-sm text-gray-700 space-y-1.5 pt-1">
                        <li>• <strong>Direction & Administration :</strong> Jean-Baptiste Maurin, Claire Dubois, Lucas Martin, Marc Delaunay</li>
                        <li>• <strong>Site pilote Vercors :</strong> Lucien Perrier et les équipes de forage</li>
                        <li>• <strong>Recherche UGA :</strong> Dr. Isabelle Morel et Sophie Nguyen</li>
                        <li>• <strong>IT & Sécurité :</strong> Thomas Vidal et l'équipe support</li>
                    </ul>
                    <div class="pt-3">
                        <a href="{{ route('front.equipe') }}"
                           class="inline-block bg-purple-800 hover:bg-purple-900 text-white px-5 py-2.5 rounded text-sm font-semibold">
                            Découvrir tous les membres de l'équipe →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. NOS TROIS SITES D'IMPLANTATION --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-wrap justify-between items-end mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Nos sites d'implantation</h2>
                <p class="text-sm text-gray-500 mt-1">Trois sites complémentaires entre la Drôme et l'Isère.</p>
            </div>
            <a href="{{ route('front.sites') }}" class="text-sm font-semibold text-purple-700 hover:underline">
                Voir la page détaillée des sites →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($sites as $site)
                @php
                    $imageSite = match($site->type) {
                        'siege' => 'images/sites/valence.jpg',
                        'extraction' => 'images/sites/vercors.jpg',
                        default => 'images/sites/grenoble.jpg',
                    };
                @endphp

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm flex flex-col justify-between hover:border-purple-400 transition">
                    <div>
                        <div class="aspect-video bg-gray-100 overflow-hidden">
                            <img src="{{ asset($imageSite) }}" alt="{{ $site->nom }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <span class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded capitalize mb-2">
                                {{ $site->type }}
                            </span>
                            <h3 class="font-bold text-lg text-gray-900">{{ $site->nom }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $site->adresse }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('front.sites.show', $site) }}" class="text-sm font-semibold text-purple-700 hover:text-purple-900">
                            Consulter la fiche du site →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. DERNIÈRES ACTUALITÉS --}}
    <section class="bg-white border-t border-gray-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Actualités récentes</h2>
                <a href="{{ route('front.actualites') }}" class="text-sm font-semibold text-purple-700 hover:underline">
                    Toutes les actualités →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($actualites as $actu)
                    <article class="bg-gray-50 p-6 rounded-lg border border-gray-200 flex flex-col justify-between">
                        <div>
                            <div class="text-xs text-gray-400 mb-2">{{ $actu->publie_at->format('d/m/Y') }}</div>
                            <h3 class="font-bold text-base text-gray-900 mb-2">{{ $actu->titre }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-3">{{ $actu->contenu }}</p>
                        </div>
                        <a href="{{ route('front.actualites.show', $actu) }}" class="mt-4 text-sm font-semibold text-purple-700 hover:underline">
                            Lire l'article →
                        </a>
                    </article>
                @empty
                    <p class="text-sm text-gray-500 col-span-3">Aucune actualité publiée pour le moment.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
