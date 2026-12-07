@extends('front.layout')

@section('title', 'Actualités — VEM')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Actualités & Publications</h1>
        <p class="text-slate-600 text-sm mb-8">Suivez l'avancement des campagnes exploratoires et des travaux de recherche de VEM.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($actualites as $actu)
                <article class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <div class="flex justify-between text-xs text-slate-400 mb-2">
                        <span>Publié le {{ $actu->publie_at->format('d/m/Y') }}</span>
                        <span>Par {{ $actu->auteur->name }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">{{ $actu->titre }}</h2>
                    <p class="text-sm text-slate-600 mb-4 line-clamp-4">{{ $actu->contenu }}</p>
                    <a href="{{ route('front.actualites.show', $actu) }}" class="text-sm font-semibold text-emerald-700 hover:underline">
                        Lire l'article complet →
                    </a>
                </article>
            @empty
                <div class="bg-white p-8 rounded-xl text-center text-slate-500 col-span-2">
                    Aucun communiqué disponible pour le moment.
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $actualites->links() }}</div>
    </div>
@endsection
