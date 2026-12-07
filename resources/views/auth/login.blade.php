<x-guest-layout>
    <!-- Statut de session -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-5">
        <h1 style="color: #431407;" class="text-xl font-bold">Connexion</h1>
        <p class="text-xs text-gray-500 mt-1">
            Identifiez-vous pour accéder au tableau de bord et aux relevés de forage.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Adresse e-mail -->
        <div>
            <label for="email" style="color: #431407;" class="block font-semibold text-sm mb-1">
                Adresse e-mail
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   style="border-color: #fed7aa;"
                   class="block w-full rounded-md border px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:border-orange-600 focus:ring-2 focus:ring-orange-200" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Mot de passe -->
        <div class="mt-4">
            <label for="password" style="color: #431407;" class="block font-semibold text-sm mb-1">
                Mot de passe
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   style="border-color: #fed7aa;"
                   class="block w-full rounded-md border px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:border-orange-600 focus:ring-2 focus:ring-orange-200" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Se souvenir de moi & Mot de passe oublié -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       style="accent-color: #c2410c;"
                       class="rounded border-orange-300 shadow-sm">
                <span class="ms-2 text-xs text-gray-600">Se souvenir de moi</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="color: #c2410c;"
                   class="text-xs font-medium hover:underline">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <!-- Bouton de connexion -->
        <div class="mt-6">
            <button type="submit"
                    style="background-color: #c2410c; color: #ffffff;"
                    class="w-full py-2.5 px-4 rounded-md font-semibold text-sm shadow-sm hover:opacity-90 transition cursor-pointer">
                Se connecter
            </button>
        </div>
    </form>
</x-guest-layout>
