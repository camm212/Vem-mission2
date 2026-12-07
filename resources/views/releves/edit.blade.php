<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Modifier le relevé #{{ $releve->id }}</h2>
            <a href="{{ route('releves.show', $releve) }}" class="text-sm text-gray-600 hover:underline">← Retour</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('releves.update', $releve) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site</label>
                            <select name="site_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}" {{ $releve->site_id == $site->id ? 'selected' : '' }}>
                                        {{ $site->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date du relevé</label>
                            <input type="date" name="date_releve" value="{{ old('date_releve', $releve->date_releve->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Profondeur (m)</label>
                        <input type="number" step="0.01" name="profondeur" value="{{ old('profondeur', $releve->profondeur) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Observations</label>
                        <textarea name="observations" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('observations', $releve->observations) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Anomalies</label>
                        <textarea name="anomalies" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('anomalies', $releve->anomalies) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('releves.show', $releve) }}" class="px-4 py-2 border rounded-md text-gray-700">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
