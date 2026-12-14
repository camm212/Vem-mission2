<x-app-layout>
    <div style="background-color: #fff7f5; color: #29150e;" class="min-h-screen py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div style="background-color: #431407; border-color: #7c2d12;"
                 class="text-white rounded-xl p-6 border shadow-sm flex items-center justify-between">
                <div>
                    <span style="background-color: #ff7f6a; color: #431407;"
                          class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                        Modification profil
                    </span>
                    <h1 class="text-xl font-bold">{{ $user->name }}</h1>
                </div>
                <a href="{{ route('admin.users.index') }}"
                   style="color: #ffb4a2;"
                   class="text-sm hover:underline">
                    ← Retour à la liste
                </a>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user) }}" method="POST"
                  style="border-color: #fed7aa;"
                  class="bg-white border rounded-xl p-6 shadow-sm space-y-5">
                @csrf
                @method('PUT')

                @php $currentRole = old('role', $user->roles->first()?->name); @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Matricule VEM *</label>
                        <input type="text" name="matricule" value="{{ old('matricule', $user->matricule) }}" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nom complet *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Adresse e-mail *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Poste / Fonction</label>
                        <input type="text" name="poste" value="{{ old('poste', $user->poste) }}"
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Rôle applicatif *</label>
                        <select name="role" required style="border-color: #fed7aa;"
                                class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $currentRole === $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Site d'affectation</label>
                        <select name="site_id" style="border-color: #fed7aa;"
                                class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                            <option value="">Tous les sites / Siège</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}" {{ (string) old('site_id', $user->site_id) === (string) $site->id ? 'selected' : '' }}>
                                    {{ $site->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Plafond validation achat (€ HT) *</label>
                        <input type="number" step="0.01" min="0" name="plafond_validation_achat"
                               value="{{ old('plafond_validation_achat', $user->plafond_validation_achat ?? 0) }}" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                            <input type="checkbox" name="actif" value="1"
                                   {{ old('actif', $user->actif ?? true) ? 'checked' : '' }}
                                   style="accent-color: #c2410c;">
                            <span>Compte actif</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nouveau mot de passe (optionnel)</label>
                        <input type="password" name="password" placeholder="Laisser vide pour conserver"
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation"
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-orange-100">
                    <a href="{{ route('admin.users.index') }}"
                       style="border-color: #fed7aa; color: #7c2d12;"
                       class="border px-4 py-2 rounded-lg text-sm font-medium">
                        Annuler
                    </a>
                    <button type="submit"
                            style="background-color: #c2410c; color: #ffffff;"
                            class="hover:opacity-90 px-6 py-2 rounded-lg text-sm font-semibold cursor-pointer">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
