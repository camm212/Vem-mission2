@extends('front.layout')

@section('title', $actualite->titre . ' — VEM')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('front.actualites') }}" class="text-sm text-emerald-700 hover:underline">
            ← Retour aux actualités
        </a>

        <article class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 mt-4">
            <div class="text-xs text-slate-400 mb-2">
                Publié le {{ $actualite->publie_at->format('d/m/Y') }} par {{ $actualite->auteur->name }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">{{ $actualite->titre }}</h1>
            <div class="text-slate-700 text-base leading-relaxed whitespace-pre-line">
                {{ $actualite->contenu }}
            </div>
        </article>
    </div>
@endsection
