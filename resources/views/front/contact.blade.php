@extends('front.layout')

@section('title', 'Contact & Partenariat — VEM')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Contact & Demande de partenariat</h1>
        <p class="text-slate-600 text-sm mb-8">
            Vous êtes un partenaire scientifique, un investisseur, une collectivité ou un riverain ? Écrivez directement à notre équipe.
        </p>

        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 p-4 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4 text-sm">
                <div>
                    <h3 class="font-bold text-slate-900">Siège social</h3>
                    <p class="text-slate-600">Zone Artisanale<br>26000 Valence</p>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">Site pilote</h3>
                    <p class="text-slate-600">Massif du Vercors<br>26420 La Chapelle-en-Vercors</p>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">Recherche & UGA</h3>
                    <p class="text-slate-600">Domaine Universitaire<br>38400 Saint-Martin-d'Hères</p>
                </div>
            </div>

            <div class="md:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <form action="{{ route('front.contact.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700">Objet de votre démarche</label>
                        <select name="type" id="type" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm text-sm">
                            <option value="contact" {{ old('type') === 'contact' ? 'selected' : '' }}>Demande d'information / Contact général</option>
                            <option value="partenariat" {{ old('type') === 'partenariat' ? 'selected' : '' }}>Proposition de partenariat / Investissement</option>
                        </select>
                        @error('type') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nom" class="block text-sm font-medium text-slate-700">Nom / Organisation</label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm text-sm">
                            @error('nom') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email professionnel</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm text-sm">
                            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-700">Votre message</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm text-sm">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">
                        Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
