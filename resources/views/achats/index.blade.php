<x-app-layout>
    <div style="background-color: #fff7f5; color: #29150e;" class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- En-tête --}}
            <div style="background-color: #431407; border-color: #7c2d12;"
                 class="text-white rounded-xl p-6 border shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span style="background-color: #ff7f6a; color: #431407;"
                          class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded mb-2">
                        Approvisionnements & Fournisseurs
                    </span>
                    <h1 class="text-2xl font-bold">Gestion des achats</h1>
                    <p style="color: #ffb4a2;" class="text-sm mt-1">
                        Création de bons de commande multi-articles, validation selon plafond et réception automatique en stock.
                    </p>
                </div>

                <div style="background-color: #7c2d12; border-color: #ff7f6a;"
                     class="border rounded-lg px-4 py-2.5 text-xs">
                    <div class="text-orange-200">Votre plafond de validation</div>
                    <div class="text-white font-bold text-sm mt-0.5">
                        {{ number_format((float) (auth()->user()->plafond_validation_achat ?? 0), 2, ',', ' ') }} € HT
                    </div>
                </div>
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

            {{-- Création d'une nouvelle commande (Multi-lignes dynamique) --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 style="color: #431407;" class="text-base font-bold">Nouveau bon de commande</h2>
                    <button type="button" onclick="ajouterLigneCommande()"
                            style="background-color: #ffedd5; color: #9a3412;"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold hover:opacity-90 cursor-pointer">
                        + Ajouter une ligne article
                    </button>
                </div>

                <form action="{{ route('achats.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Fournisseur *</label>
                            <select name="fournisseur_id" required style="border-color: #fed7aa;"
                                    class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                                <option value="">Sélectionner un fournisseur...</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Site de destination</label>
                            <select name="site_id" style="border-color: #fed7aa;"
                                    class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                                <option value="">Site principal / Stock général</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}">{{ $site->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Notes / Référence chantier</label>
                            <input type="text" name="notes" placeholder="ex: Campagne forage Vercors Nord"
                                   style="border-color: #fed7aa;"
                                   class="w-full rounded-lg border px-3 py-2 text-sm">
                        </div>
                    </div>

                    {{-- Lignes d'articles --}}
                    <div id="lignes-commande-container" class="space-y-3">
                        <div class="ligne-commande grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-orange-50/50 p-3 rounded-lg border border-orange-100">
                            <div class="md:col-span-6">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Article *</label>
                                <select name="lignes[0][article_id]" required style="border-color: #fed7aa;"
                                        class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                                    <option value="">Choisir un article...</option>
                                    @foreach($articles as $article)
                                        <option value="{{ $article->id }}" data-prix="{{ $article->prix_unitaire_ht ?? 0 }}">
                                            [{{ $article->reference }}] {{ $article->nom }} (Stock: {{ $article->quantite }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Quantité *</label>
                                <input type="number" name="lignes[0][quantite]" min="1" value="1" required
                                       style="border-color: #fed7aa;"
                                       class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Prix unitaire HT (€) *</label>
                                <input type="number" step="0.01" min="0" name="lignes[0][prix_unitaire]" value="0.00" required
                                       style="border-color: #fed7aa;"
                                       class="w-full rounded-lg border px-3 py-2 text-sm bg-white">
                            </div>
                            <div class="md:col-span-1 flex justify-end">
                                <button type="button" onclick="supprimerLigneCommande(this)"
                                        class="text-xs text-red-600 hover:underline py-2 px-1 cursor-pointer">
                                    Suppr.
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                style="background-color: #c2410c; color: #ffffff;"
                                class="hover:opacity-90 px-6 py-2.5 rounded-lg text-sm font-semibold cursor-pointer">
                            Créer la commande
                        </button>
                    </div>
                </form>
            </div>

            {{-- Filtre statut + Liste des commandes --}}
            <div style="border-color: #fed7aa;" class="bg-white border rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-orange-100 bg-orange-50/40 flex flex-wrap items-center justify-between gap-3">
                    <h2 style="color: #431407;" class="text-base font-bold">Commandes fournisseurs</h2>

                    <form method="GET" action="{{ route('achats.index') }}" class="flex items-center gap-2">
                        <select name="statut" style="border-color: #fed7aa;"
                                class="rounded-lg border px-3 py-1.5 text-sm bg-white">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="commandee" {{ request('statut') === 'commandee' ? 'selected' : '' }}>Commandée</option>
                            <option value="recue" {{ request('statut') === 'recue' ? 'selected' : '' }}>Reçue</option>
                        </select>
                        <button type="submit"
                                style="background-color: #c2410c; color: #ffffff;"
                                class="px-3.5 py-1.5 rounded-lg text-sm font-semibold hover:opacity-90 cursor-pointer">
                            Filtrer
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead style="background-color: #fff1ec; color: #431407;" class="border-b border-orange-200 text-xs uppercase">
                        <tr>
                            <th class="py-3 px-4">N° Commande</th>
                            <th class="py-3 px-4">Fournisseur & Site</th>
                            <th class="py-3 px-4">Articles</th>
                            <th class="py-3 px-4 text-right">Total HT</th>
                            <th class="py-3 px-4 text-center">Statut</th>
                            <th class="py-3 px-4 text-right">Workflow</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100">
                        @forelse($commandes as $cmd)
                            @php
                                $totalCmd = $cmd->lignes->sum(fn ($l) => $l->quantite * (float) $l->prix_unitaire);
                            @endphp
                            <tr class="hover:bg-orange-50/40 align-top">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-mono font-bold text-gray-900">{{ $cmd->numero ?? ('CMD-' . $cmd->id) }}</div>
                                    <div class="text-xs text-gray-400">{{ optional($cmd->date_commande)->format('d/m/Y') ?? $cmd->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">Par {{ $cmd->user->name ?? '—' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-gray-900">{{ $cmd->fournisseur->nom ?? '—' }}</div>
                                    <div class="text-xs text-gray-500">{{ $cmd->site->nom ?? 'Stock général' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <ul class="text-xs space-y-1 text-gray-700">
                                        @foreach($cmd->lignes as $ligne)
                                            <li>
                                                • <strong>{{ $ligne->quantite }}×</strong> {{ $ligne->article->nom ?? 'Article' }}
                                                <span class="text-gray-400">({{ number_format((float) $ligne->prix_unitaire, 2, ',', ' ') }} €)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3.5 px-4 text-right font-bold text-gray-900 whitespace-nowrap">
                                    {{ number_format($totalCmd, 2, ',', ' ') }} €
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($cmd->statut === 'recue')
                                        <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                                Reçue
                                            </span>
                                    @elseif($cmd->statut === 'commandee')
                                        <span style="background-color: #ffedd5; color: #9a3412;" class="text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                                Commandée
                                            </span>
                                    @else
                                        <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                                En attente
                                            </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-y-1.5">
                                    @if($cmd->statut === 'en_attente' || $cmd->statut === 'brouillon')
                                        <form action="{{ route('achats.valider', $cmd) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background-color: #c2410c; color: #ffffff;"
                                                    class="px-3 py-1 rounded text-xs font-semibold hover:opacity-90 cursor-pointer">
                                                Valider
                                            </button>
                                        </form>
                                    @elseif($cmd->statut === 'commandee')
                                        <form action="{{ route('achats.receptionner', $cmd) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background-color: #431407; color: #ffb4a2;"
                                                    class="px-3 py-1 rounded text-xs font-semibold hover:opacity-90 cursor-pointer">
                                                Réceptionner en stock
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">
                                                Reçue le {{ optional($cmd->date_reception)->format('d/m/Y') ?? '—' }}
                                            </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">Aucune commande enregistrée.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($commandes, 'links'))
                    <div class="px-4 py-3 border-t border-orange-100 bg-orange-50/30">
                        {{ $commandes->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        let indexLigne = 1;

        function ajouterLigneCommande() {
            const container = document.getElementById('lignes-commande-container');
            const premiereLigne = container.querySelector('.ligne-commande');
            if (!premiereLigne) return;

            const clone = premiereLigne.cloneNode(true);
            clone.querySelectorAll('select, input').forEach((el) => {
                const name = el.getAttribute('name');
                if (name) {
                    el.setAttribute('name', name.replace(/lignes\[\d+\]/, `lignes[${indexLigne}]`));
                }
                if (el.tagName === 'INPUT') {
                    el.value = el.type === 'number' && el.name.includes('quantite') ? '1' : '0.00';
                }
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                }
            });

            container.appendChild(clone);
            indexLigne++;
        }

        function supprimerLigneCommande(btn) {
            const container = document.getElementById('lignes-commande-container');
            const lignes = container.querySelectorAll('.ligne-commande');
            if (lignes.length > 1) {
                btn.closest('.ligne-commande').remove();
            }
        }
    </script>
</x-app-layout>
