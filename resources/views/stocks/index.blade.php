<x-app-layout>
    <div style="background-color: #fff7f5; color: #29150e;" class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- En-tête --}}
            <div style="background-color: #431407; border-color: #7c2d12;"
                 class="text-white rounded-xl p-6 border shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span style="background-color: #ff7f6a; color: #431407;"
                          class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                        Logistique & Inventaire VEM
                    </span>
                    <h1 class="text-2xl font-bold">Gestion des stocks & mouvements</h1>
                    <p style="color: #ffb4a2;" class="text-sm mt-1">
                        Suivi des quantités, alertes de seuil critique, valorisation HT et traçabilité des entrées/sorties.
                    </p>
                </div>

                <a href="{{ route('achats.index') }}"
                   style="background-color: #ff7f6a; color: #431407;"
                   class="hover:opacity-95 px-4 py-2.5 rounded-lg text-sm font-bold whitespace-nowrap self-start md:self-auto">
                    Passer une commande d'achat →
                </a>
            </div>

            {{-- Messages flash / erreurs --}}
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
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- KPIs Stock --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Références en stock</div>
                    <div style="color: #431407;" class="text-2xl font-bold mt-1">{{ $kpis['total_references'] ?? 0 }}</div>
                </div>
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Articles sous seuil d'alerte</div>
                    <div class="text-2xl font-bold mt-1 {{ ($kpis['en_alerte'] ?? 0) > 0 ? 'text-red-600' : 'text-emerald-700' }}">
                        {{ $kpis['en_alerte'] ?? 0 }}
                    </div>
                </div>
                <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-xs font-semibold uppercase text-gray-500">Valorisation totale estimée HT</div>
                    <div style="color: #c2410c;" class="text-2xl font-bold mt-1">
                        {{ number_format((float) ($kpis['valorisation_totale'] ?? 0), 2, ',', ' ') }} €
                    </div>
                </div>
            </div>

            {{-- Formulaire d'ajout d'un nouvel article --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-6 shadow-sm">
                <h2 style="color: #431407;" class="text-base font-bold mb-4">Nouvel article au catalogue</h2>

                <form action="{{ route('stocks.articles.store') }}" method="POST"
                      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Référence *</label>
                        <input type="text" name="reference" value="{{ old('reference') }}" required
                               placeholder="ex: FOR-CAR-012"
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Désignation *</label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               placeholder="ex: Couronne diamantée Ø85mm"
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Catégorie *</label>
                        <select name="categorie" required style="border-color: #fed7aa;"
                                class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                            <option value="materiel" {{ old('categorie') === 'materiel' ? 'selected' : '' }}>Matériel</option>
                            <option value="outil" {{ old('categorie') === 'outil' ? 'selected' : '' }}>Outil</option>
                            <option value="piece" {{ old('categorie') === 'piece' ? 'selected' : '' }}>Pièce détachée</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Unité *</label>
                        <input type="text" name="unite" value="{{ old('unite', 'unité') }}" required
                               placeholder="unité, kg, lot..."
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Quantité initiale *</label>
                        <input type="number" name="quantite" value="{{ old('quantite', 0) }}" min="0" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Seuil d'alerte *</label>
                        <input type="number" name="seuil_alerte" value="{{ old('seuil_alerte', 5) }}" min="0" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Prix unitaire HT (€) *</label>
                        <input type="number" step="0.01" name="prix_unitaire_ht" value="{{ old('prix_unitaire_ht', 0) }}" min="0" required
                               style="border-color: #fed7aa;"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Site / Emplacement</label>
                        <div class="flex gap-2">
                            <select name="site_id" style="border-color: #fed7aa;"
                                    class="w-1/2 rounded-lg border px-2 py-2 text-sm bg-white">
                                <option value="">Site...</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}" {{ (string) old('site_id') === (string) $site->id ? 'selected' : '' }}>
                                        {{ $site->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="emplacement" value="{{ old('emplacement') }}"
                                   placeholder="Rayon B2"
                                   style="border-color: #fed7aa;"
                                   class="w-1/2 rounded-lg border px-2.5 py-2 text-sm">
                        </div>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                        <button type="submit"
                                style="background-color: #c2410c; color: #ffffff;"
                                class="hover:opacity-90 px-5 py-2 rounded-lg text-sm font-semibold cursor-pointer">
                            Enregistrer l'article
                        </button>
                    </div>
                </form>
            </div>

            {{-- Filtres + Tableau du stock --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-orange-100 bg-orange-50/40">
                    <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap items-center gap-3">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Référence ou nom d'article..."
                               style="border-color: #fed7aa;"
                               class="rounded-lg border px-3 py-1.5 text-sm bg-white">

                        <select name="categorie" style="border-color: #fed7aa;"
                                class="rounded-lg border px-3 py-1.5 text-sm bg-white">
                            <option value="">Toutes catégories</option>
                            <option value="materiel" {{ request('categorie') === 'materiel' ? 'selected' : '' }}>Matériel</option>
                            <option value="outil" {{ request('categorie') === 'outil' ? 'selected' : '' }}>Outil</option>
                            <option value="piece" {{ request('categorie') === 'piece' ? 'selected' : '' }}>Pièce détachée</option>
                        </select>

                        <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" name="alerte_uniquement" value="1"
                                   style="accent-color: #c2410c;"
                                {{ request()->boolean('alerte_uniquement') ? 'checked' : '' }}>
                            <span>Alertes uniquement</span>
                        </label>

                        <button type="submit"
                                style="background-color: #c2410c; color: #ffffff;"
                                class="px-4 py-1.5 rounded-lg text-sm font-semibold hover:opacity-90 cursor-pointer">
                            Filtrer
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead style="background-color: #fff1ec; color: #431407;" class="border-b border-orange-200 text-xs uppercase">
                        <tr>
                            <th class="py-3 px-4">Réf / Article</th>
                            <th class="py-3 px-4">Catégorie & Site</th>
                            <th class="py-3 px-4 text-right">Stock actuel</th>
                            <th class="py-3 px-4 text-right">Valeur HT</th>
                            <th class="py-3 px-4">Mouvement rapide (Entrée / Sortie)</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100">
                        @forelse($articles as $article)
                            @php $enAlerte = $article->quantite <= $article->seuil_alerte; @endphp
                            <tr class="hover:bg-orange-50/40">
                                <td class="py-3.5 px-4">
                                        <span style="background-color: #ffedd5; color: #9a3412;"
                                              class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded">
                                            {{ $article->reference }}
                                        </span>
                                    <div class="font-bold text-gray-900 mt-1">{{ $article->nom }}</div>
                                    @if($article->emplacement)
                                        <div class="text-xs text-gray-400">Emplacement : {{ $article->emplacement }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="capitalize text-gray-800">{{ $article->categorie }}</div>
                                    <div class="text-xs text-gray-500">{{ $article->site->nom ?? 'Tous sites' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="font-bold text-base {{ $enAlerte ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $article->quantite }} <span class="text-xs font-normal text-gray-500">{{ $article->unite ?? 'u' }}</span>
                                    </div>
                                    <div class="text-xs {{ $enAlerte ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                                        Seuil : {{ $article->seuil_alerte }} {{ $enAlerte ? '• ALERTE' : '' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-right font-semibold text-gray-800 whitespace-nowrap">
                                    {{ number_format($article->quantite * (float) ($article->prix_unitaire_ht ?? 0), 2, ',', ' ') }} €
                                </td>
                                <td class="py-3.5 px-4">
                                    <form action="{{ route('stocks.mouvement', $article) }}" method="POST"
                                          class="flex flex-wrap items-center gap-1.5">
                                        @csrf
                                        <select name="type" style="border-color: #fed7aa;"
                                                class="rounded border px-2 py-1 text-xs bg-white">
                                            <option value="entree">+ Entrée</option>
                                            <option value="sortie">- Sortie</option>
                                        </select>
                                        <input type="number" name="quantite" min="1" value="1" required
                                               style="border-color: #fed7aa;"
                                               class="w-16 rounded border px-2 py-1 text-xs">
                                        <input type="text" name="motif" placeholder="Motif (chantier, maintenance...)" required
                                               style="border-color: #fed7aa;"
                                               class="w-40 rounded border px-2 py-1 text-xs">
                                        <button type="submit"
                                                style="background-color: #431407; color: #ffffff;"
                                                class="px-2.5 py-1 rounded text-xs font-semibold hover:opacity-90 cursor-pointer">
                                            OK
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">Aucun article en stock.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($articles, 'links'))
                    <div class="px-4 py-3 border-t border-orange-100 bg-orange-50/30">
                        {{ $articles->links() }}
                    </div>
                @endif
            </div>

            {{-- Historique récent des mouvements --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-6 shadow-sm">
                <h2 style="color: #431407;" class="text-base font-bold mb-4">Derniers mouvements de stock</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead style="background-color: #fff1ec; color: #431407;" class="border-b border-orange-200 uppercase">
                        <tr>
                            <th class="py-2.5 px-3">Date</th>
                            <th class="py-2.5 px-3">Article</th>
                            <th class="py-2.5 px-3">Type</th>
                            <th class="py-2.5 px-3 text-right">Quantité</th>
                            <th class="py-2.5 px-3">Motif / Commande</th>
                            <th class="py-2.5 px-3">Opérateur</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100">
                        @forelse($derniersMouvements as $mvt)
                            <tr>
                                <td class="py-2.5 px-3 text-gray-500 whitespace-nowrap">{{ $mvt->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-2.5 px-3 font-semibold text-gray-900">{{ $mvt->article->nom ?? '—' }}</td>
                                <td class="py-2.5 px-3">
                                    @if($mvt->type === 'entree')
                                        <span class="bg-emerald-100 text-emerald-800 font-semibold px-2 py-0.5 rounded">Entrée</span>
                                    @else
                                        <span style="background-color: #ffedd5; color: #9a3412;" class="font-semibold px-2 py-0.5 rounded">Sortie</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right font-bold">
                                    {{ $mvt->type === 'entree' ? '+' : '-' }}{{ $mvt->quantite }}
                                </td>
                                <td class="py-2.5 px-3 text-gray-600">{{ $mvt->motif ?? '—' }}</td>
                                <td class="py-2.5 px-3 text-gray-700">{{ $mvt->user->name ?? 'Système' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-400">Aucun mouvement enregistré.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
