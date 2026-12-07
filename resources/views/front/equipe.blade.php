@extends('front.layout')

@section('title', 'Notre équipe — VEM')

@section('content')
    <div class="bg-purple-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-purple-300 text-xs uppercase tracking-widest font-semibold mb-2">
                Organisation interne
            </p>
            <h1 class="text-3xl font-bold">L'équipe VEM</h1>
            <p class="text-purple-100 text-sm mt-2 max-w-2xl leading-relaxed">
                {{ $pageEquipe->contenu ?? 'Les collaborateurs et responsables de Vercorium Extraction & Modélisation répartis entre le siège de Valence, le site pilote du Vercors et le laboratoire partenaire UGA de Grenoble.' }}
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
        @php
            $poles = [
                'Direction et administration — Siège de Valence' => [
                    [
                        'photo' => 'images/equipe/maurin.jpg',
                        'nom' => 'Jean-Baptiste Maurin',
                        'poste' => 'Directeur général et cofondateur',
                        'role' => 'Pilote la stratégie globale de l\'entreprise et la recherche de financements.',
                    ],
                    [
                        'photo' => 'images/equipe/dubois.jpg',
                        'nom' => 'Claire Dubois',
                        'poste' => 'Assistante de direction',
                        'role' => 'Assure la coordination administrative et le suivi institutionnel au siège de Valence.',
                    ],
                    [
                        'photo' => 'images/equipe/martin.jpg',
                        'nom' => 'Lucas Martin',
                        'poste' => 'Comptable junior',
                        'role' => 'En charge des opérations financières courantes et du suivi comptable.',
                    ],
                    [
                        'photo' => 'images/equipe/delaunay.jpg',
                        'nom' => 'Marc Delaunay',
                        'poste' => 'Cofondateur — Appui logistique',
                        'role' => 'Ancien dirigeant d\'une PME de logistique, intervient sur l\'organisation des flux et transports.',
                    ],
                ],
                'Exploitation minière — Site pilote du Vercors' => [
                    [
                        'photo' => 'images/equipe/perrier.jpg',
                        'nom' => 'Lucien Perrier',
                        'poste' => 'Chef de site du Vercors',
                        'role' => 'Supervise les opérations quotidiennes sur le site pilote : forage exploratoire, maintenance et logistique terrain.',
                    ],
                ],
                'Données et recherche — Laboratoire UGA Grenoble' => [
                    [
                        'photo' => 'images/equipe/morel.jpg',
                        'nom' => 'Dr. Isabelle Morel',
                        'poste' => 'Cofondatrice et référente scientifique',
                        'role' => 'Enseignante-chercheuse en matériaux à l\'Université Grenoble Alpes, pilote les analyses scientifiques du vercorium.',
                    ],
                    [
                        'photo' => 'images/equipe/nguyen.jpg',
                        'nom' => 'Sophie Nguyen',
                        'poste' => 'Responsable data science',
                        'role' => 'Supervise la modélisation des données géologiques et des séries de mesures issues des capteurs.',
                    ],
                ],
                'Informatique et sécurité — Siège de Valence' => [
                    [
                        'photo' => 'images/equipe/vidal.jpg',
                        'nom' => 'Thomas Vidal',
                        'poste' => 'Responsable IT et sécurité',
                        'role' => 'Pilote l\'infrastructure numérique, la cybersécurité et le système d\'information multi-sites.',
                    ],
                    [
                        'photo' => 'images/equipe/boukili.jpg',
                        'nom' => 'Fared Boukili',
                        'poste' => 'Administrateur systèmes junior',
                        'role' => 'Assure le maintien en condition opérationnelle des serveurs, postes et interconnexions.',
                    ],
                    [
                        'photo' => 'images/equipe/riousset.jpg',
                        'nom' => 'Manon Riousset',
                        'poste' => 'Administratrice systèmes junior',
                        'role' => 'Participe à l\'administration système, aux sauvegardes et à la supervision réseau.',
                    ],
                    [
                        'photo' => 'images/equipe/chan.jpg',
                        'nom' => 'Julie Chan',
                        'poste' => 'Technicienne support',
                        'role' => 'Assure l\'assistance informatique de premier niveau auprès des collaborateurs.',
                    ],
                    [
                        'photo' => 'images/equipe/mandouri.jpg',
                        'nom' => 'Adel Mandouri',
                        'poste' => 'Technicien support',
                        'role' => 'Assure le support utilisateur, le déploiement des équipements et l\'assistance terrain.',
                    ],
                ],
            ];
        @endphp

        @foreach($poles as $titrePole => $membres)
            <section>
                <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-2">
                    {{ $titrePole }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($membres as $m)
                        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:border-purple-400 transition flex flex-col">
                            <div class="aspect-square bg-gray-100 overflow-hidden">
                                <img src="{{ asset($m['photo']) }}"
                                     alt="{{ $m['nom'] }}"
                                     class="w-full h-full object-cover object-center">
                            </div>
                            <div class="p-5 flex-grow flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-base text-gray-900">{{ $m['nom'] }}</h3>
                                    <div class="text-xs font-semibold text-purple-700 mt-0.5 mb-3">{{ $m['poste'] }}</div>
                                    <p class="text-xs text-gray-600 leading-relaxed">{{ $m['role'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
