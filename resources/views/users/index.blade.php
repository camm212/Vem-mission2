<x-app-layout>
    <div style="background-color: #fff7f5; color: #29150e;" class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- En-tête --}}
            <div style="background-color: #431407; border-color: #7c2d12;"
                 class="text-white rounded-xl p-6 border shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span style="background-color: #ff7f6a; color: #431407;"
                          class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                        Ressources Humaines & Habilitations
                    </span>
                    <h1 class="text-2xl font-bold">Gestion des utilisateurs</h1>
                    <p style="color: #ffb4a2;" class="text-sm mt-1">
                        Matricules, affectations sur sites, rôles Spatie, plafonds de validation d'achat et accès actifs.
                    </p>
                </div>

                <a href="{{ route('admin.users.create') }}"
                   style="background-color: #ff7f6a; color: #431407;"
                   class="hover:opacity-95 px-4 py-2.5 rounded-lg text-sm font-bold whitespace-nowrap self-start md:self-auto">
                    + Ajouter un collaborateur
                </a>
            </div>

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            {{-- KPIs --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Effectif total</div>
                    <div style="color: #431407;" class="text-2xl font-bold mt-1">{{ $stats['total'] ?? $users->total() }}</div>
                </div>
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Comptes actifs</div>
                    <div style="color: #c2410c;" class="text-2xl font-bold mt-1">{{ $stats['actifs'] ?? 0 }}</div>
                </div>
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Valideurs d'achat</div>
                    <div style="color: #7c2d12;" class="text-2xl font-bold mt-1">{{ $stats['valideurs'] ?? 0 }}</div>
                </div>
            </div>

            {{-- Filtres --}}
            <form method="GET" action="{{ route('admin.users.index') }}"
                  style="border-color: #fed7aa;"
                  class="bg-white border rounded-xl p-4 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Rechercher nom, e-mail, matricule..."
                       style="border-color: #fed7aa;"
                       class="rounded-lg border px-3 py-2 text-sm focus:outline-none focus:border-orange-600">

                <select name="role" style="border-color: #fed7aa;"
                        class="rounded-lg border px-3 py-2 text-sm bg-white focus:outline-none focus:border-orange-600">
                    <option value="">Tous les rôles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>

                <select name="site_id" style="border-color: #fed7aa;"
                        class="rounded-lg border px-3 py-2 text-sm bg-white focus:outline-none focus:border-orange-600">
                    <option value="">Tous les sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}" {{ (string) request('site_id') === (string) $site->id ? 'selected' : '' }}>
                            {{ $site->nom }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            style="background-color: #c2410c; color: #ffffff;"
                            class="flex-1 hover:opacity-90 px-4 py-2 rounded-lg text-sm font-semibold cursor-pointer">
                        Filtrer
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       style="border-color: #fed7aa; color: #7c2d12;"
                       class="border bg-orange-50/60 hover:bg-orange-100/60 px-3 py-2 rounded-lg text-sm font-medium">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tableau des utilisateurs --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead style="background-color: #fff1ec; color: #431407;" class="border-b border-orange-200 text-xs uppercase">
                        <tr>
                            <th class="py-3.5 px-4">Collaborateur</th>
                            <th class="py-3.5 px-4">Site & Poste</th>
                            <th class="py-3.5 px-4">Rôle(s)</th>
                            <th class="py-3.5 px-4 text-right">Plafond achat</th>
                            <th class="py-3.5 px-4 text-center">Statut</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100">
                        @forelse($users as $user)
                            <tr class="hover:bg-orange-50/40">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    @if($user->matricule)
                                        <span style="background-color: #ffedd5; color: #9a3412;"
                                              class="inline-block text-[11px] font-mono font-semibold px-2 py-0.5 rounded mt-1">
                                                {{ $user->matricule }}
                                            </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-gray-800 font-medium">{{ $user->site->nom ?? 'Non affecté' }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->poste ?? '—' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @forelse($user->roles as $role)
                                        <span style="background-color: #431407; color: #ffb4a2;"
                                              class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded mr-1 mb-1">
                                                {{ $role->name }}
                                            </span>
                                    @empty
                                        <span class="text-xs text-gray-400">Aucun rôle</span>
                                    @endforelse
                                </td>
                                <td class="py-3.5 px-4 text-right font-semibold text-gray-900">
                                    {{ number_format((float) ($user->plafond_validation_achat ?? 0), 2, ',', ' ') }} €
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($user->actif ?? true)
                                        <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                                Actif
                                            </span>
                                    @else
                                        <span class="inline-block bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                                Suspendu
                                            </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       style="color: #c2410c;"
                                       class="font-semibold hover:underline text-xs">
                                        Modifier
                                    </a>

                                    <form action="{{ route('admin.users.toggle-actif', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="border-color: #fed7aa; color: #7c2d12;"
                                                class="border bg-orange-50/70 hover:bg-orange-100 px-2.5 py-1 rounded text-xs font-medium cursor-pointer">
                                            {{ ($user->actif ?? true) ? 'Suspendre' : 'Activer' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    Aucun utilisateur trouvé.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($users, 'links'))
                    <div class="px-4 py-3 border-t border-orange-100 bg-orange-50/30">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
