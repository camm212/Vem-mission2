<x-app-layout>
    <div style="background-color: #fff7f5; color: #29150e;" class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div style="background-color: #431407; border-color: #7c2d12;"
                 class="text-white rounded-xl p-6 border shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span style="background-color: #ff7f6a; color: #431407;"
                          class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                        Pilotage ERP Interne
                    </span>
                    <h1 class="text-2xl font-bold">Bonjour, {{ auth()->user()->name }}</h1>
                    <p style="color: #ffb4a2;" class="text-sm mt-1">
                        Vue synthétique des effectifs, de l'état des stocks et des commandes fournisseurs VEM.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('stocks.index') }}"
                       style="background-color: #ff7f6a; color: #431407;"
                       class="px-4 py-2 rounded-lg text-sm font-bold hover:opacity-95">
                        Gérer les stocks
                    </a>
                    <a href="{{ route('achats.index') }}"
                       style="border-color: #ffb4a2;"
                       class="border text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/10">
                        Suivi des achats
                    </a>
                </div>
            </div>

            @php
                $articles = \App\Models\Article::all();
                $nbAlertes = $articles->filter(fn ($a) => $a->quantite <= $a->seuil_alerte)->count();
                $valeurStock = $articles->sum(fn ($a) => $a->quantite * (float) ($a->prix_unitaire_ht ?? 0));
                $cmdEnAttente = \App\Models\CommandeFournisseur::where('statut', 'en_attente')->count();
                $cmdEnCours = \App\Models\CommandeFournisseur::where('statut', 'commandee')->count();
                $usersActifs = \App\Models\User::where('actif', true)->count();
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <a href="{{ route('stocks.index', ['alerte_uniquement' => 1]) }}"
                   style="border-color: #fed7aa;"
                   class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition block">
                    <div class="text-xs font-semibold uppercase text-gray-500">Alertes stock critique</div>
                    <div class="text-3xl font-bold mt-2 {{ $nbAlertes > 0 ? 'text-red-600' : 'text-emerald-700' }}">
                        {{ $nbAlertes }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Sur {{ $articles->count() }} références suivies</div>
                </a>

                <a href="{{ route('stocks.index') }}"
                   style="border-color: #fed7aa;"
                   class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition block">
                    <div class="text-xs font-semibold uppercase text-gray-500">Valorisation stock HT</div>
                    <div style="color: #c2410c;" class="text-3xl font-bold mt-2">
                        {{ number_format($valeurStock, 0, ',', ' ') }} €
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Inventaire cumulé des sites</div>
                </a>

                <a href="{{ route('achats.index') }}"
                   style="border-color: #fed7aa;"
                   class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition block">
                    <div class="text-xs font-semibold uppercase text-gray-500">Commandes fournisseurs</div>
                    <div style="color: #431407;" class="text-3xl font-bold mt-2">{{ $cmdEnAttente + $cmdEnCours }}</div>
                    <div class="text-xs text-gray-500 mt-1">{{ $cmdEnAttente }} à valider • {{ $cmdEnCours }} à réceptionner</div>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   style="border-color: #fed7aa;"
                   class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition block">
                    <div class="text-xs font-semibold uppercase text-gray-500">Collaborateurs actifs</div>
                    <div style="color: #7c2d12;" class="text-3xl font-bold mt-2">{{ $usersActifs }}</div>
                    <div class="text-xs text-gray-500 mt-1">Accès habilités & rôles RBAC</div>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
