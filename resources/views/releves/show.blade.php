<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Relevé #{{ $releve->id }} — {{ $releve->site->nom }}
            </h2>
            <a href="{{ route('releves.index') }}" class="text-sm text-gray-600 hover:underline">← Retour à la liste</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm border-b pb-4">
                    <div>
                        <span class="text-gray-500 block text-xs">Date</span>
                        <strong>{{ $releve->date_releve->format('d/m/Y') }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs">Site</span>
                        <strong>{{ $releve->site->nom }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs">Opérateur</span>
                        <strong>{{ $releve->operateur->name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block text-xs">Profondeur</span>
                        <strong>{{ $releve->profondeur }} m</strong>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs uppercase text-gray-500 font-semibold">Observations</h4>
                    <p class="text-sm text-gray-800 mt-1">{{ $releve->observations ?: 'Aucune observation.' }}</p>
                </div>

                @if($releve->anomalies)
                    <div class="bg-red-50 border border-red-200 p-3 rounded text-sm text-red-800">
                        <strong>Anomalies signalées :</strong> {{ $releve->anomalies }}
                    </div>
                @endif
            </div>

            {{-- Mesures capteurs associées --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-4">Mesures des capteurs associées</h3>

                <table class="w-full text-sm text-left mb-6">
                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-2">Capteur</th>
                        <th class="px-4 py-2">Valeur mesurée</th>
                        <th class="px-4 py-2">Date / Heure</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y">
                    @forelse($releve->mesures as $mesure)
                        <tr>
                            <td class="px-4 py-2 font-medium">{{ $mesure->typeCapteur->nom }}</td>
                            <td class="px-4 py-2">{{ (float)$mesure->valeur }} {{ $mesure->typeCapteur->unite }}</td>
                            <td class="px-4 py-2 text-gray-500">{{ $mesure->mesure_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">Aucune mesure capteur enregistrée.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                @can('releves.create')
                    <form action="{{ route('releves.mesures.store', $releve) }}" method="POST" class="border-t pt-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Capteur</label>
                            <select name="type_capteur_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                @foreach($typesCapteur as $tc)
                                    <option value="{{ $tc->id }}">{{ $tc->nom }} ({{ $tc->unite }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Valeur</label>
                            <input type="number" step="0.0001" name="valeur" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Horodatage</label>
                            <input type="datetime-local" name="mesure_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                            + Ajouter mesure
                        </button>
                    </form>
                @endcan
            </div>

        </div>
    </div>
</x-app-layout>
