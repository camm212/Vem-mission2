<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion — Vercorium Extraction & Modélisation</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color: #fff7f5; color: #29150e;" class="font-sans antialiased">
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
    {{-- En-tête avec badge VEM corail/saumon --}}
    <div class="text-center mb-6">
        <a href="{{ route('front.home') }}" class="inline-flex flex-col items-center gap-2 group">
                    <span style="background-color: #431407; border-color: #7c2d12;"
                          class="inline-flex items-center gap-2.5 px-4 py-2 rounded-lg border shadow-sm">
                        <span style="background-color: #ff7f6a; color: #431407;"
                              class="font-bold px-2 py-0.5 rounded text-xs tracking-wider">
                            VEM
                        </span>
                        <span class="text-white font-semibold text-sm">
                            Espace interne
                        </span>
                    </span>
        </a>
        <p class="text-xs text-gray-500 mt-2">
            Vercorium Extraction & Modélisation — Accès collaborateurs
        </p>
    </div>

    {{-- Carte du formulaire --}}
    <div style="border-color: #fed7aa;"
         class="w-full sm:max-w-md px-6 py-7 bg-white border shadow-sm overflow-hidden sm:rounded-xl">
        {{ $slot }}
    </div>

    {{-- Lien retour vers le site public --}}
    <div class="mt-6">
        <a href="{{ route('front.home') }}"
           style="color: #c2410c;"
           class="text-xs font-semibold hover:underline">
            ← Retour au site vitrine VEM
        </a>
    </div>
</div>
</body>
</html>
