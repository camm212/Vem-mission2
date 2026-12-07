@extends('front.layout')

@section('title', 'Rapports environnementaux — VEM')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Rapports environnementaux périodiques</h1>
        <p class="text-slate-600 text-sm mb-8">
            Dans le cadre de sa démarche d'exploitation responsable dans le massif du Vercors, VEM publie et archive ses bilans environnementaux mensuels et trimestriels.
        </p>

        @if(session('error'))
            <div class="bg-amber-100 text-amber-800 p-4 rounded-lg mb-6 text-sm">{{ session('error') }}</div>
        @endif

        {{-- Filtres par périodicité et année --}}
        <form method="GET" action="{{ route('front.rapports') }}" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600">Périodicité</label>
                <select name="type" class="mt-1 rounded-md border-slate-300 text-sm">
                    <option value="">Tous les rapports</option>
                    <option value="mensuel" {{ request('type') === 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                    <option value="trimestriel" {{ request('type') === 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600">Année</label>
                <select name="annee" class="mt-1 rounded-md border-slate-300 text-sm">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $an)
                        <option value="{{ $an }}" {{ request('annee') == $an ? 'selected' : '' }}>{{ $an }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded-md text-sm hover:bg-slate-800">
                Filtrer
            </button>
            <a href="{{ route('front.rapports') }}" class="px-4 py-2 border border-slate-300 rounded-md text-sm text-slate-600">
                Réinitialiser
            </a>
        </form>

        {{-- Liste des rapports archivés --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Titre du rapport</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Période</th>
                    <th class="px-6 py-3">Année</th>
                    <th class="px-6 py-3 text-right">Document</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse($rapports as $rapport)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $rapport->titre }}</td>
                        <td class="px-6 py-4 capitalize">
                                <span class="bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    {{ $rapport->type }}
                                </span>
                        </td>
                        <td class="px-6 py-4">{{ $rapport->periode }}</td>
                        <td class="px-6 py-4">{{ $rapport->annee }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('front.rapports.download', $rapport) }}"
                               class="inline-block bg-slate-900 text-white text-xs px-3 py-1.5 rounded hover:bg-slate-700">
                                Consulter / PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Aucun rapport environnemental archivé pour ces critères.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $rapports->links() }}</div>
    </div>
@endsection
