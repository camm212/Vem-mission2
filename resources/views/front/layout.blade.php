<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VEM — Vercorium Extraction & Modélisation')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

<header class="bg-purple-950 text-white border-b border-purple-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('front.home') }}" class="flex items-center gap-3">
            <span class="bg-purple-600 text-white font-bold px-2.5 py-1 rounded text-sm tracking-wider">VEM</span>
            <span class="font-semibold text-sm sm:text-base tracking-tight">Vercorium Extraction & Modélisation</span>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('front.home') }}" class="hover:text-purple-300 {{ request()->routeIs('front.home') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                Accueil
            </a>
            <a href="{{ route('front.sites') }}" class="hover:text-purple-300 {{ request()->routeIs('front.sites*') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                Nos sites
            </a>
            <a href="{{ route('front.equipe') }}" class="hover:text-purple-300 {{ request()->routeIs('front.equipe') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                L'équipe
            </a>
            <a href="{{ route('front.actualites') }}" class="hover:text-purple-300 {{ request()->routeIs('front.actualites*') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                Actualités
            </a>
            <a href="{{ route('front.rapports') }}" class="hover:text-purple-300 {{ request()->routeIs('front.rapports*') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                Rapports
            </a>
            <a href="{{ route('front.contact') }}" class="hover:text-purple-300 {{ request()->routeIs('front.contact') ? 'text-purple-300 font-semibold border-b-2 border-purple-400 py-5' : 'text-gray-200' }}">
                Contact
            </a>
        </nav>

        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded text-sm font-medium">
                    Espace interne
                </a>
            @else
                <a href="{{ route('login') }}" class="border border-purple-400/50 hover:bg-purple-900 text-white px-4 py-2 rounded text-sm">
                    Connexion
                </a>
            @endauth
        </div>
    </div>
</header>

<main class="flex-grow">
    @yield('content')
</main>

<footer class="bg-purple-950 text-purple-200 text-sm mt-16 border-t border-purple-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <div class="font-bold text-white mb-2">Vercorium Extraction & Modélisation</div>
            <p class="text-xs text-purple-300 leading-relaxed">
                Société fondée en 2024 à Valence. Extraction pilote dans le massif du Vercors et modélisation scientifique en partenariat avec l'Université Grenoble Alpes.
            </p>
        </div>
        <div>
            <div class="font-semibold text-white mb-2">Plan du site</div>
            <ul class="text-xs space-y-1.5 text-purple-300">
                <li><a href="{{ route('front.sites') }}" class="hover:text-white">Nos trois implantations (Valence, Vercors, Grenoble)</a></li>
                <li><a href="{{ route('front.equipe') }}" class="hover:text-white">Présentation de l'équipe</a></li>
                <li><a href="{{ route('front.rapports') }}" class="hover:text-white">Rapports environnementaux</a></li>
                <li><a href="{{ route('front.contact') }}" class="hover:text-white">Contact et partenariats</a></li>
            </ul>
        </div>
        <div>
            <div class="font-semibold text-white mb-2">Coordonnées</div>
            <ul class="text-xs space-y-1.5 text-purple-300">
                <li>Siège : Zone Artisanale, 26000 Valence</li>
                <li>Site d'extraction : Massif du Vercors (Drôme)</li>
                <li>Laboratoire : Campus UGA, Saint-Martin-d'Hères</li>
            </ul>
        </div>
    </div>
</footer>

</body>
</html>
