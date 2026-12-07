<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Modifier le mouvement #{{ $mouvement->id }}</h2>
            <a href="{{ route('mouvements-minerai.index') }}" class="text-sm text-gray-600 hover:underline">← Retour</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('mouvements-minerai.update', $mouvement) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type de mouvement</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="extraction" {{ $mouvement->type === 'extraction' ? 'selected' : '' }}>Extraction</option>
                                <option value="transport" {{ $mouvement->type === 'transport' ? 'selected' : '' }}>Transport</option>
                                <option value="stockage" {{ $mouvement->type === 'stockage' ? 'selected' : '' }}>Stockage</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date</label>
                            <input type="date" name="date_mouvement" value="{{ old('date_mouvement', $mouvement->date_mouvement->format('Y-m-d')) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Volume (tonnes)</label>
                            <input type="number" step="0.01" name="volume_tonnes" value="{{ old('volume_tonnes', $mouvement->volume_tonnes) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut de la cargaison</label>
                            <select name="statut" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="prevu" {{ $mouvement->statut === 'prevu' ? 'selected' : '' }}>Prévu</option>
                                <option value="en_transit" {{ $mouvement->statut === 'en_transit' ? 'selected' : '' }}>En transit</option>
                                <option value="livre" {{ $mouvement->statut === 'livre' ? 'selected' : '' }}>Livré</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Origine</label>
                            <input type="text" name="origine" value="{{ old('origine', $mouvement->origine) }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Destination</label>
                            <input type="text" name="destination" value="{{ old('destination', $mouvement->destination) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Transporteur</label>
                        <select name="transporteur_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Transport interne / Aucun --</option>
                            @foreach($transporteurs as $tr)
                                <option value="{{ $tr->id }}" {{ $mouvement->transporteur_id == $tr->id ? 'selected' : '' }}>
                                    {{ $tr->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('mouvements-minerai.index') }}" class="px-4 py-2 border rounded-md text-gray-700">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
