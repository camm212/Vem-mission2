<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800">
                Logistique Minerai & Traçage des Cargaisons
            </h2>

            @can('transports.manage')
                <a href="{{ route('mouvements-minerai.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
                    + Enregistrer un mouvement
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg">{{ session('success') }}</div>
            @endif

            {{-- Résumé volumes --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-emerald-500">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Volume total extrait</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalExtrait, 2, ',', ' ') }} tonnes</div>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <div class="text-xs uppercase text-gray-500 font-semibold">Cargaisons actuellement en transit</div>
                    <div class="text-2xl font-bold text-amber-700 mt-1">{{ number_format($enTransit, 2, ',', ' ') }} tonnes</div>
                </div>
            </div>

            {{-- Filtres --}}
            <form method="GET" action="{{ route('mouvements-minerai.index') }}" class="bg-white p-5 rounded-lg shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-600">Type d'opération</label>
                    <select name="type" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous les types</option>
                        <option value="extraction" {{ request('type') === 'extraction' ? 'selected' : '' }}>Extraction</option>
                        <option value="transport" {{ request('type') === 'transport' ? 'selected' : '' }}>Transport</option>
                        <option value="stockage" {{ request('type') === 'stockage' ? 'selected' : '' }}>Stockage</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Statut cargaison</label>
                    <select name="statut" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous les statuts</option>
                        <option value="prevu" {{ request('statut') === 'prevu' ? 'selected' : '' }}>Prévu</option>
                        <option value="en_transit" {{ request('statut') === 'en_transit' ? 'selected' : '' }}>En transit</option>
                        <option value="livre" {{ request('statut') === 'livre' ? 'selected' : '' }}>Livré</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Transporteur</label>
                    <select name="transporteur_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous</option>
                        @foreach($transporteurs as $tr)
                            <option value="{{ $tr->id }}" {{ request('transporteur_id') == $tr->id ? 'selected' : '' }}>
                                {{ $tr->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-gray-800 text-white px-3 py-2 rounded-md text-sm hover:bg-gray-700">
                        Filtrer
                    </button>
                    <a href="{{ route('mouvements-minerai.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tableau des mouvements --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Volume</th>
                            <th class="px-6 py-3">Trajet (Origine → Destination)</th>
                            <th class="px-6 py-3">Transporteur</th>
                            <th class="px-6 py-3">Statut</th>
                            <th class="px-6 py-3">Bon PDF</th>
                            <th class="px-6 py-3 text-center">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y">
                        @forelse($mouvements as $mvt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mvt->date_mouvement->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 font-medium capitalize">{{ $mvt->type }}</td>
                                <td class="px-6 py-4 font-semibold">{{ number_format($mvt->volume_tonnes, 2, ',', ' ') }} t</td>
                                <td class="px-6 py-4">{{ $mvt->origine }} → {{ $mvt->destination ?: 'Hangar Vercors' }}</td>
                                <td class="px-6 py-4">{{ $mvt->transporteur?->nom ?? 'Interne VEM' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $badge = match($mvt->statut) {
                                            'prevu' => 'bg-gray-100 text-gray-700',
                                            'en_transit' => 'bg-amber-100 text-amber-800',
                                            'livre' => 'bg-green-100 text-green-800',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                                            {{ str_replace('_', ' ', ucfirst($mvt->statut)) }}
                                        </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('mouvements-minerai.bon-pdf', $mvt) }}"
                                       class="inline-flex items-center text-xs bg-red-50 text-red-700 border border-red-200 px-2.5 py-1 rounded hover:bg-red-100">
                                        {{ $mvt->bonTransport ? $mvt->bonTransport->numero : 'Générer PDF' }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-center space-x-2 whitespace-nowrap">
                                    @can('transports.manage')
                                        <a href="{{ route('mouvements-minerai.edit', $mvt) }}" class="text-blue-600 hover:underline">Modifier</a>
                                        <form action="{{ route('mouvements-minerai.destroy', $mvt) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Supprimer ce mouvement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-gray-500">Aucun mouvement de minerai enregistré.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $mouvements->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>
