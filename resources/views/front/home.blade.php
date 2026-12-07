@extends('front.layout')

@section('title', 'Accueil — Vercorium Extraction & Modélisation')

@section('content')
    {{-- 1. CARROUSEL D'IMAGES DES EXTRACTIONS --}}
    <section class="relative bg-stone-900 text-white overflow-hidden">
        @php
            $slides = [
                [
                    'image' => asset('images/accueil/extraction-1.jpg'),
                    'tag' => 'Site pilote du Vercors',
                    'titre' => 'Forage exploratoire en milieu alpin',
                    'texte' => 'Campagnes de prélèvement pilotées sous surveillance géotechnique et environnementale continue.',
                ],
                [
                    'image' => asset('images/accueil/extraction-2.jpg'),
                    'tag' => 'Caractérisation minérale',
                    'titre' => 'Extraction de carottes de vercorium',
                    'texte' => 'Identification des veines cristallines de vercorium avant acheminement sécurisé vers Grenoble.',
                ],
                [
                    'image' => asset('images/accueil/extraction-3.jpg'),
                    'tag' => 'Logistique & Télémétrie',
                    'titre' => 'Conditionnement et capteurs IoT',
                    'texte' => 'Chaque lot extrait est tracé et instrumenté pour mesurer vibrations, température et humidité.',
                ],
                [
        'image' => asset('images/accueil/extraction-1.jpg'),
        'tag' => 'Site pilote du Vercors',
        'titre' => 'Forage exploratoire en milieu alpin',
        'texte' => 'Campagnes de prélèvement pilotées sous surveillance géotechnique et environnementale continue.',
    ],
    [
        'image' => asset('images/accueil/extraction-2.jpg'),
        'tag' => 'Caractérisation minérale',
        'titre' => 'Extraction de carottes de vercorium',
        'texte' => 'Identification des veines cristallines de vercorium avant acheminement sécurisé vers Grenoble.',
    ],
    [
        'image' => asset('images/accueil/extraction-3.jpg'),
        'tag' => 'Logistique & Télémétrie',
        'titre' => 'Conditionnement et capteurs IoT',
        'texte' => 'Chaque lot extrait est tracé et instrumenté pour mesurer vibrations, température et humidité.',
    ],
    [
        'image' => asset('images/accueil/extraction-4.jpg'),
        'tag' => 'Suivi terrain',
        'titre' => 'Contrôle des capteurs en temps réel',
        'texte' => 'Vérification continue des mesures de forage et des paramètres environnementaux sur le massif.',
    ],
    [
        'image' => asset('images/accueil/extraction-5.jpg'),
        'tag' => 'Chaîne logistique',
        'titre' => 'Transport sécurisé des échantillons',
        'texte' => 'Acheminement des lots étiquetés depuis le site pilote vers les partenaires et laboratoires.',
    ],
            ];
        @endphp

        <div class="relative h-[440px] sm:h-[520px] w-full" id="vem-carousel">
            @foreach($slides as $i => $slide)
                <div class="vem-slide absolute inset-0 transition-opacity duration-500 {{ $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}">
                    {{-- Image en arrière-plan --}}
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['titre'] }}"
                         class="absolute inset-0 w-full h-full object-cover object-center z-0">

                    {{-- Voile corail/saumon léger --}}
                    <div style="background: linear-gradient(90deg, rgba(124, 45, 18, 0.72) 0%, rgba(255, 127, 106, 0.18) 55%, rgba(0, 0, 0, 0) 100%);"
                         class="absolute inset-0 z-0"></div>

                    {{-- Contenu texte au-dessus (z-10) --}}
                    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                        <div style="background-color: rgba(67, 20, 7, 0.62);"
                             class="max-w-xl backdrop-blur-[2px] p-6 sm:p-7 rounded-xl border border-white/20">
                            <span style="background-color: #ff7f6a;"
                                  class="inline-block text-stone-950 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded mb-3">
                                {{ $slide['tag'] }}
                            </span>
                            <h1 class="text-2xl sm:text-4xl font-bold text-white leading-tight">{{ $slide['titre'] }}</h1>
                            <p class="mt-3 text-orange-50 text-sm sm:text-base leading-relaxed">{{ $slide['texte'] }}</p>

                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ route('front.sites') }}"
                                   class="bg-white text-stone-950 hover:bg-orange-50 px-5 py-2.5 rounded font-semibold text-sm">
                                    Découvrir nos sites
                                </a>
                                <a href="{{ route('front.rapports') }}"
                                   style="background-color: rgba(234, 88, 12, 0.85);"
                                   class="hover:opacity-90 border border-white/30 text-white px-5 py-2.5 rounded font-medium text-sm">
                                    Rapports environnementaux
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Boutons Précédent / Suivant --}}
            <button type="button" onclick="vemPrevSlide()" aria-label="Image précédente"
                    style="background-color: rgba(67, 20, 7, 0.65);"
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-20 hover:opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center border border-white/25 cursor-pointer">
                ‹
            </button>
            <button type="button" onclick="vemNextSlide()" aria-label="Image suivante"
                    style="background-color: rgba(67, 20, 7, 0.65);"
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-20 hover:opacity-90 text-white w-10 h-10 rounded-full flex items-center justify-center border border-white/25 cursor-pointer">
                ›
            </button>

            {{-- Indicateurs --}}
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
                @foreach($slides as $i => $slide)
                    <button type="button" onclick="vemGoToSlide({{ $i }})"
                            class="vem-dot h-2.5 rounded-full transition-all cursor-pointer {{ $i === 0 ? 'bg-white w-7' : 'bg-white/50 w-2.5' }}"></button>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        (function () {
            let currentSlide = 0;
            const slides = document.querySelectorAll('#vem-carousel .vem-slide');
            const dots = document.querySelectorAll('#vem-carousel .vem-dot');

            function renderSlide(index) {
                if (!slides.length) return;
                currentSlide = (index + slides.length) % slides.length;

                slides.forEach((el, idx) => {
                    const active = idx === currentSlide;
                    el.classList.toggle('opacity-100', active);
                    el.classList.toggle('z-10', active);
                    el.classList.toggle('opacity-0', !active);
                    el.classList.toggle('z-0', !active);
                    el.classList.toggle('pointer-events-none', !active);
                });

                dots.forEach((dot, idx) => {
                    const active = idx === currentSlide;
                    dot.classList.toggle('bg-white', active);
                    dot.classList.toggle('w-7', active);
                    dot.classList.toggle('bg-white/50', !active);
                    dot.classList.toggle('w-2.5', !active);
                });
            }

            window.vemNextSlide = function () { renderSlide(currentSlide + 1); };
            window.vemPrevSlide = function () { renderSlide(currentSlide - 1); };
            window.vemGoToSlide = function (idx) { renderSlide(idx); };

            setInterval(function () {
                renderSlide(currentSlide + 1);
            }, 5000);
        })();
    </script>

    {{-- 2. PRÉSENTATION & ACTIVITÉS DE VEM --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-7 rounded-lg border border-orange-100 shadow-sm">
                <div style="color: #c2410c;" class="text-xs font-bold uppercase tracking-wider mb-2">La société</div>
                <h2 class="text-xl font-bold text-gray-900 mb-3">
                    {{ $pages['presentation']->titre ?? 'Présentation de VEM' }}
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $pages['presentation']->contenu ?? 'Fondée en février 2024 à Valence par Jean-Baptiste Maurin, Dr. Isabelle Morel et Marc Delaunay, VEM explore et valorise le vercorium découvert dans le massif du Vercors.' }}
                </p>
            </div>

            <div class="bg-white p-7 rounded-lg border border-orange-100 shadow-sm">
                <div style="color: #c2410c;" class="text-xs font-bold uppercase tracking-wider mb-2">Nos missions</div>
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
    <section class="bg-white border-y border-orange-100 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <div class="rounded-lg overflow-hidden border border-orange-100 shadow-sm">
                        <img src="{{ asset('images/accueil/equipe-groupe.jpg') }}"
                             alt="Équipe Vercorium Extraction & Modélisation"
                             class="w-full h-72 sm:h-96 object-cover">
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-4">
                    <span style="background-color: #ffedd5; color: #9a3412;" class="inline-block text-xs font-semibold px-3 py-1 rounded">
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
                           style="background-color: #c2410c;"
                           class="inline-block hover:opacity-90 text-white px-5 py-2.5 rounded text-sm font-semibold">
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
            <a href="{{ route('front.sites') }}" style="color: #c2410c;" class="text-sm font-semibold hover:underline">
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

                <div class="bg-white border border-orange-100 rounded-lg overflow-hidden shadow-sm flex flex-col justify-between hover:border-orange-300 transition">
                    <div>
                        <div class="aspect-video bg-gray-100 overflow-hidden">
                            <img src="{{ asset($imageSite) }}" alt="{{ $site->nom }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <span style="background-color: #ffedd5; color: #9a3412;" class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded capitalize mb-2">
                                {{ $site->type }}
                            </span>
                            <h3 class="font-bold text-lg text-gray-900">{{ $site->nom }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $site->adresse }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('front.sites.show', $site) }}" style="color: #c2410c;" class="text-sm font-semibold hover:underline">
                            Consulter la fiche du site →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. DERNIÈRES ACTUALITÉS --}}
    <section class="bg-white border-t border-orange-100 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Actualités récentes</h2>
                <a href="{{ route('front.actualites') }}" style="color: #c2410c;" class="text-sm font-semibold hover:underline">
                    Toutes les actualités →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($actualites as $actu)
                    <article class="bg-orange-50/40 p-6 rounded-lg border border-orange-100 flex flex-col justify-between">
                        <div>
                            <div class="text-xs text-gray-400 mb-2">{{ $actu->publie_at->format('d/m/Y') }}</div>
                            <h3 class="font-bold text-base text-gray-900 mb-2">{{ $actu->titre }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-3">{{ $actu->contenu }}</p>
                        </div>
                        <a href="{{ route('front.actualites.show', $actu) }}" style="color: #c2410c;" class="mt-4 text-sm font-semibold hover:underline">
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
