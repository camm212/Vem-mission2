@extends('front.layout')

@section('title', 'Nos sites — VEM')

@section('content')
    <div style="background-color: var(--corail-900);" class="text-white py-12 border-b border-orange-950/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span style="background-color: var(--corail-saumon);" class="inline-block text-stone-950 text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                Implantations VEM
            </span>
            <h1 class="text-3xl font-bold">Nos sites d'implantation</h1>
            <p style="color: var(--corail-saumon-clair);" class="text-sm mt-2 max-w-2xl">
                VEM s'appuie sur trois sites opérationnels entre la Drôme et l'Isère pour piloter l'ensemble de sa chaîne de valeur.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($sites as $site)
                @php
                    $imageSite = match($site->type) {
                        'siege' => 'images/sites/valence.jpg',
                        'extraction' => 'images/sites/vercors.jpg',
                        default => 'images/sites/grenoble.jpg',
                    };
                @endphp

                <div style="border-color: var(--corail-bord);" class="bg-white border rounded-lg overflow-hidden shadow-sm flex flex-col justify-between transition hover:shadow-md">
                    <div>
                        <div class="aspect-video bg-orange-50 overflow-hidden">
                            <img src="{{ asset($imageSite) }}"
                                 alt="{{ $site->nom }}"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <span style="background-color: #ffedd5; color: var(--corail-800);" class="text-xs font-semibold px-2.5 py-1 rounded capitalize">
                                    {{ $site->type }}
                                </span>
                                <span class="text-xs text-gray-400">Site #{{ $site->id }}</span>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $site->nom }}</h2>
                            <p class="text-sm text-gray-600">{{ $site->adresse }}</p>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        <a href="{{ route('front.sites.show', $site) }}"
                           style="background-color: var(--corail-700);"
                           class="block text-center hover:opacity-90 text-white py-2 px-4 rounded text-sm font-semibold transition">
                            Voir les détails du site
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
