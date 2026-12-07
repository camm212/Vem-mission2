<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800">
                Relevés de forage & Mesures capteurs
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('releves.export', request()->query()) }}"
                   class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">
                    Exporter capteurs (CSV)
                </a>

                @can('releves.create')
                    <a href="{{ route('releves.create') }}"
                       class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
                        + Nouveau relevé
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Formulaire de filtrage --}}
            <form method="GET" action="{{ route('releves.index') }}" class="bg-white p-5 rounded-lg shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-600">Site</label>
                    <select name="site_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous les sites</option>
                        @foreach($sites as $site)
                            <option value="{{ $site->id }}" {{ request('site_id') == $site->id ? 'selected' : '' }}>
                                {{ $site->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Opérateur</label>
                    <select name="operateur_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous</option>
                        @foreach($operateurs as $op)
                            <option value="{{ $op->id }}" {{ request('operateur_id') == $op->id ? 'selected' : '' }}>
                                {{ $op->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Type de capteur</label>
                    <select name="type_capteur_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">Tous</option>
                        @foreach($typesCapteur as $tc)
                            <option value="{{ $tc->id }}" {{ request('type_capteur_id') == $tc->id ? 'selected' : '' }}>
                                {{ $tc->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Du</label>
                    <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600">Au</label>
                    <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-gray-800 text-white px-3 py-2 rounded-md text-sm hover:bg-gray-700">
                        Filtrer
                    </button>
                    <a href="{{ route('releves.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tableau des relevés --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Site</th>
                            <th class="px-6 py-3">Opérateur</th>
                            <th class="px-6 py-3">Profondeur</th>
                            <th class="px-6 py-3">Mesures capteurs</th>
                            <th class="px-6 py-3">Anomalies</th>
                            <th class="px-6 py-3 text-center">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y">
                        @forelse($releves as $releve)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $releve->date_releve->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 font-medium">{{ $releve->site->nom }}</td>
                                <td class="px-6 py-4">{{ $releve->operateur->name }}</td>
                                <td class="px-6 py-4">{{ $releve->profondeur }} m</td>
                                <td class="px-6 py-4">
                                    @forelse($releve->mesures as $mesure)
                                        <span class="inline-block bg-indigo-50 text-indigo-700 text-xs px-2 py-0.5 rounded mr-1 mb-1">
                                                {{ $mesure->typeCapteur->nom }} : {{ (float)$mesure->valeur }} {{ $mesure->typeCapteur->unite }}
                                            </span>
                                    @empty
                                        <span class="text-gray-400 text-xs">Aucune mesure</span>
                                    @endforelse
                                </td>
                                <td class="px-6 py-4">
                                    @if($releve->anomalies)
                                        <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded">Anomalie</span>
                                    @else
                                        <span class="text-gray-400 text-xs">RAS</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center space-x-2 whitespace-nowrap">
                                    <a href="{{ route('releves.show', $releve) }}" class="text-indigo-600 hover:underline">Détails</a>
                                    @can('releves.edit')
                                        <a href="{{ route('releves.edit', $releve) }}" class="text-blue-600 hover:underline">Modifier</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-gray-500">Aucun relevé trouvé.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $releves->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>
