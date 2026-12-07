<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Espace personnel — {{ $user->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Profil : <span class="font-medium text-indigo-700">{{ $user->roles->first()?->name ?? 'Utilisateur' }}</span>
                </p>
            </div>
            <span class="text-xs text-gray-400">
                Vercorium Extraction & Modélisation (VEM)
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Cartes KPIs selon permissions --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @if(!is_null($stats['releves_count']))
                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-indigo-500">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Relevés de forage</div>
                        <div class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['releves_count'] }}</div>
                    </div>
                @endif

                @if(!is_null($stats['minerai_tonnes']))
                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-emerald-500">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Minerai extrait</div>
                        <div class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($stats['minerai_tonnes'], 2, ',', ' ') }} t</div>
                    </div>
                @endif

                @if(!is_null($stats['articles_alerte']))
                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 {{ $stats['articles_alerte'] > 0 ? 'border-red-500' : 'border-green-500' }}">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Alertes stock bas</div>
                        <div class="text-2xl font-bold {{ $stats['articles_alerte'] > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">
                            {{ $stats['articles_alerte'] }} article(s)
                        </div>
                    </div>
                @endif

                @if(!is_null($stats['users_count']))
                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-blue-500">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Utilisateurs actifs</div>
                        <div class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['users_count'] }}</div>
                    </div>
                @endif

                @if(!is_null($stats['messages_non_lus']))
                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-amber-500">
                        <div class="text-xs uppercase text-gray-500 font-semibold">Messages non lus</div>
                        <div class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['messages_non_lus'] }}</div>
                    </div>
                @endif
            </div>

            {{-- Alertes stock bas (si autorisé et s'il y en a) --}}
            @if($articlesEnAlerte->isNotEmpty())
                <div class="bg-red-50 border border-red-200 rounded-lg p-5">
                    <h3 class="text-sm font-bold text-red-800 uppercase mb-2">
                        Attention — Articles sous le seuil d'alerte
                    </h3>
                    <ul class="divide-y divide-red-100 text-sm text-red-700">
                        @foreach($articlesEnAlerte as $art)
                            <li class="py-1.5 flex justify-between">
                                <span><strong>{{ $art->reference }}</strong> — {{ $art->nom }}</span>
                                <span>Stock : <strong>{{ $art->quantite }}</strong> (Seuil : {{ $art->seuil_alerte }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Derniers relevés de forage --}}
                @can('releves.view')
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-800 mb-4">Derniers relevés de forage</h3>
                        @forelse($derniersReleves as $rel)
                            <div class="border-b last:border-0 py-2.5 flex justify-between text-sm">
                                <div>
                                    <span class="font-medium text-gray-800">{{ $rel->site->nom }}</span>
                                    <span class="text-gray-500 text-xs block">Par {{ $rel->operateur->name }} — Profondeur : {{ $rel->profondeur }} m</span>
                                </div>
                                <span class="text-gray-400 text-xs">{{ $rel->date_releve->format('d/m/Y') }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Aucun relevé enregistré pour le moment.</p>
                        @endforelse
                    </div>
                @endcan

                {{-- Derniers mouvements de minerai --}}
                @can('transports.view')
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-800 mb-4">Derniers mouvements de minerai</h3>
                        @forelse($derniersMouvements as $mvt)
                            <div class="border-b last:border-0 py-2.5 flex justify-between text-sm">
                                <div>
                                    <span class="font-medium capitalize text-gray-800">{{ $mvt->type }} ({{ $mvt->volume_tonnes }} t)</span>
                                    <span class="text-gray-500 text-xs block">{{ $mvt->origine }} → {{ $mvt->destination ?? 'Stockage' }}</span>
                                </div>
                                <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700 self-center">
                                    {{ $mvt->statut }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Aucun mouvement de minerai enregistré.</p>
                        @endforelse
                    </div>
                @endcan

                {{-- Actualités & Rapports (visible notamment pour Partenaire, Chercheur, Direction) --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Actualités internes & publications</h3>
                    @forelse($dernieresActualites as $actu)
                        <div class="border-b last:border-0 py-2.5">
                            <div class="font-medium text-sm text-gray-800">{{ $actu->titre }}</div>
                            <p class="text-xs text-gray-500 line-clamp-2 mt-0.5">{{ $actu->contenu }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Aucune actualité publiée.</p>
                    @endforelse
                </div>

                @can('rapports.view')
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-base font-semibold text-gray-800 mb-4">Derniers rapports environnementaux</h3>
                        @forelse($derniersRapports as $rap)
                            <div class="border-b last:border-0 py-2.5 flex justify-between items-center text-sm">
                                <span>{{ $rap->titre }} ({{ $rap->periode }} {{ $rap->annee }})</span>
                                <span class="text-xs text-indigo-600 uppercase">{{ $rap->type }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Aucun rapport archivé.</p>
                        @endforelse
                    </div>
                @endcan
            </div>

        </div>
    </div>
</x-app-layout>
