<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Nouveau relevé de forage</h2>
            <a href="{{ route('releves.index') }}" class="text-sm text-gray-600 hover:underline">← Retour</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('releves.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site d'extraction</label>
                            <select name="site_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}" {{ $site->type === 'extraction' ? 'selected' : '' }}>
                                        {{ $site->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date du relevé</label>
                            <input type="date" name="date_releve" value="{{ old('date_releve', date('Y-m-d')) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Profondeur atteinte (en mètres)</label>
                        <input type="number" step="0.01" name="profondeur" value="{{ old('profondeur') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Observations terrain</label>
                        <textarea name="observations" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('observations') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Anomalies constatées (optionnel)</label>
                        <textarea name="anomalies" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('anomalies') }}</textarea>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Relevés des capteurs IoT (optionnel)</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($typesCapteur as $tc)
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">
                                        {{ $tc->nom }} ({{ $tc->unite }})
                                    </label>
                                    <input type="number" step="0.0001" name="mesures[{{ $tc->id }}]" value="{{ old('mesures.' . $tc->id) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('releves.index') }}" class="px-4 py-2 border rounded-md text-gray-700">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Enregistrer le relevé
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
