<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VEM — Vercorium Extraction & Modélisation')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --corail-950: #431407;
            --corail-900: #7c2d12;
            --corail-800: #9a3412;
            --corail-700: #c2410c;
            --corail-600: #ea580c;
            --corail-500: #f97316;
            --corail-saumon: #ff7f6a;
            --corail-saumon-clair: #ffb4a2;
            --corail-saumon-doux: #ffd6cc;
            --corail-fond: #fff7f5;
            --corail-carte: #ffffff;
            --corail-bord: #fed7aa;
        }

        html, body {
            background-color: var(--corail-fond);
            color: #29150e;
        }

        /* Harmonisation globale vers le thème corail / saumon sur toutes les vues */
        main .bg-gray-50,
        main .bg-slate-50,
        main .bg-purple-50,
        main .bg-indigo-50 {
            background-color: #fff1ec !important;
        }

        main .bg-purple-950,
        main .bg-purple-900,
        main .bg-indigo-950,
        main .bg-indigo-900 {
            background-color: var(--corail-900) !important;
        }

        main .bg-purple-800,
        main .bg-purple-700,
        main .bg-purple-600,
        main .bg-indigo-800,
        main .bg-indigo-700,
        main .bg-indigo-600 {
            background-color: var(--corail-700) !important;
        }

        main .hover\:bg-purple-950:hover,
        main .hover\:bg-purple-900:hover,
        main .hover\:bg-purple-800:hover,
        main .hover\:bg-purple-700:hover,
        main .hover\:bg-indigo-800:hover,
        main .hover\:bg-indigo-700:hover {
            background-color: var(--corail-800) !important;
        }

        main .bg-purple-100,
        main .bg-purple-200,
        main .bg-indigo-100 {
            background-color: #ffedd5 !important;
        }

        main .text-purple-950,
        main .text-purple-900,
        main .text-purple-800,
        main .text-purple-700,
        main .text-purple-600,
        main .text-indigo-800,
        main .text-indigo-700 {
            color: var(--corail-800) !important;
        }

        main .text-purple-300,
        main .text-purple-200,
        main .text-purple-100 {
            color: var(--corail-saumon-clair) !important;
        }

        main .border-purple-400,
        main .border-purple-300,
        main .border-purple-200,
        main .border-gray-200,
        main .hover\:border-purple-400:hover,
        main .hover\:border-purple-300:hover {
            border-color: var(--corail-bord) !important;
        }

        main input:focus,
        main textarea:focus,
        main select:focus {
            outline: none;
            border-color: var(--corail-600) !important;
            box-shadow: 0 0 0 3px rgba(255, 127, 106, 0.25) !important;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen antialiased">

<header style="background-color: var(--corail-950); border-color: var(--corail-900);" class="text-white border-b sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
        {{-- Logo / Nom --}}
        <a href="{{ route('front.home') }}" class="flex items-center gap-2 shrink-0">
            <span style="background-color: var(--corail-saumon);" class="text-stone-950 font-bold px-2.5 py-1 rounded text-xs sm:text-sm tracking-wider">VEM</span>
            <span class="font-semibold text-sm tracking-tight whitespace-nowrap xl:hidden">Vercorium</span>
            <span class="hidden xl:inline font-semibold text-base tracking-tight whitespace-nowrap">Vercorium Extraction & Modélisation</span>
        </a>

        {{-- Navigation principale --}}
        <nav class="hidden md:flex items-center gap-3 lg:gap-5 text-xs lg:text-sm">
            <a href="{{ route('front.home') }}"
               style="{{ request()->routeIs('front.home') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.home') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Accueil
            </a>
            <a href="{{ route('front.sites') }}"
               style="{{ request()->routeIs('front.sites*') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.sites*') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Nos sites
            </a>
            <a href="{{ route('front.equipe') }}"
               style="{{ request()->routeIs('front.equipe') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.equipe') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                L'équipe
            </a>
            <a href="{{ route('front.partenaires') }}"
               style="{{ request()->routeIs('front.partenaires*') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.partenaires*') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Partenaires
            </a>
            <a href="{{ route('front.actualites') }}"
               style="{{ request()->routeIs('front.actualites*') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.actualites*') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Actualités
            </a>
            <a href="{{ route('front.rapports') }}"
               style="{{ request()->routeIs('front.rapports*') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.rapports*') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Rapports
            </a>
            <a href="{{ route('front.contact') }}"
               style="{{ request()->routeIs('front.contact') ? 'color: var(--corail-saumon-clair); border-color: var(--corail-saumon);' : '' }}"
               class="hover:opacity-90 whitespace-nowrap {{ request()->routeIs('front.contact') ? 'font-semibold border-b-2 py-5' : 'text-orange-100' }}">
                Contact
            </a>
        </nav>

        {{-- Connexion / Espace interne --}}
        <div class="flex items-center gap-2 shrink-0">
            @auth
                <a href="{{ route('dashboard') }}"
                   style="background-color: var(--corail-saumon);"
                   class="hover:opacity-95 text-stone-950 px-3 py-1.5 rounded text-xs sm:text-sm font-semibold whitespace-nowrap">
                    Espace interne
                </a>
            @else
                <a href="{{ route('login') }}"
                   style="border-color: var(--corail-saumon-clair);"
                   class="border hover:bg-white/10 text-white px-3 py-1.5 rounded text-xs sm:text-sm whitespace-nowrap">
                    Connexion
                </a>
            @endauth

            <button type="button" onclick="toggleMobileMenu()" aria-label="Ouvrir le menu"
                    class="md:hidden p-2 rounded text-orange-100 hover:bg-white/10">
                ☰
            </button>
        </div>
    </div>

    <div id="vem-mobile-menu" style="background-color: var(--corail-900);" class="hidden md:hidden px-4 py-3 space-y-2 text-sm border-t border-white/10">
        <a href="{{ route('front.home') }}" class="block py-1.5 text-orange-50 hover:text-white">Accueil</a>
        <a href="{{ route('front.sites') }}" class="block py-1.5 text-orange-50 hover:text-white">Nos sites</a>
        <a href="{{ route('front.equipe') }}" class="block py-1.5 text-orange-50 hover:text-white">L'équipe</a>
        <a href="{{ route('front.partenaires') }}" class="block py-1.5 text-orange-50 hover:text-white">Partenaires</a>
        <a href="{{ route('front.actualites') }}" class="block py-1.5 text-orange-50 hover:text-white">Actualités</a>
        <a href="{{ route('front.rapports') }}" class="block py-1.5 text-orange-50 hover:text-white">Rapports</a>
        <a href="{{ route('front.contact') }}" class="block py-1.5 text-orange-50 hover:text-white">Contact</a>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('vem-mobile-menu');
        if (menu) menu.classList.toggle('hidden');
    }
</script>

<main class="flex-grow">
    @yield('content')
</main>

<footer style="background-color: var(--corail-950); border-color: var(--corail-900);" class="text-orange-100 text-sm mt-16 border-t">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <div class="font-bold text-white mb-2">Vercorium Extraction & Modélisation</div>
            <p style="color: var(--corail-saumon-clair);" class="text-xs leading-relaxed">
                Société fondée en 2024 à Valence. Extraction pilote dans le massif du Vercors et modélisation scientifique en partenariat avec l'Université Grenoble Alpes.
            </p>
        </div>
        <div>
            <div class="font-semibold text-white mb-2">Plan du site</div>
            <ul style="color: var(--corail-saumon-clair);" class="text-xs space-y-1.5">
                <li><a href="{{ route('front.sites') }}" class="hover:text-white">Nos trois implantations (Valence, Vercors, Grenoble)</a></li>
                <li><a href="{{ route('front.equipe') }}" class="hover:text-white">Présentation de l'équipe</a></li>
                <li><a href="{{ route('front.partenaires') }}" class="hover:text-white">Nos partenaires scientifiques et industriels</a></li>
                <li><a href="{{ route('front.rapports') }}" class="hover:text-white">Rapports environnementaux</a></li>
                <li><a href="{{ route('front.contact') }}" class="hover:text-white">Contact et partenariats</a></li>
            </ul>
        </div>
        <div>
            <div class="font-semibold text-white mb-2">Coordonnées</div>
            <ul style="color: var(--corail-saumon-clair);" class="text-xs space-y-1.5">
                <li>Siège : Zone Artisanale, 26000 Valence</li>
                <li>Site d'extraction : Massif du Vercors (Drôme)</li>
                <li>Laboratoire : Campus UGA, Saint-Martin-d'Hères</li>
            </ul>
        </div>
    </div>
</footer>

</body>
</html>
