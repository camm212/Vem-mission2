@extends('front.layout')

@section('title', 'Nos sites — VEM')

@section('content')
    <div class="bg-purple-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold">Nos sites d'implantation</h1>
            <p class="text-purple-200 text-sm mt-2">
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

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="aspect-video bg-gray-100 overflow-hidden">
                            <img src="{{ asset($imageSite) }}"
                                 alt="{{ $site->nom }}"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-1 rounded capitalize">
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
                           class="block text-center bg-purple-800 hover:bg-purple-900 text-white py-2 px-4 rounded text-sm font-medium">
                            Voir les détails du site
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
