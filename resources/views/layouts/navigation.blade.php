<nav x-data="{ open: false }" style="background-color: #ffffff; border-color: #fed7aa;" class="border-b shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold" style="color: #431407;">
                        <span style="background-color: #ff7f6a; color: #431407;"
                              class="font-extrabold px-2.5 py-1 rounded text-xs tracking-wider">
                            VEM
                        </span>
                        <span>Espace interne</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-5 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Tableau de bord
                    </x-nav-link>

                    @can('releves.view')
                        <x-nav-link :href="route('releves.index')" :active="request()->routeIs('releves.*')">
                            Forages & Capteurs
                        </x-nav-link>
                    @endcan

                    @can('transports.view')
                        <x-nav-link :href="route('mouvements-minerai.index')" :active="request()->routeIs('mouvements-minerai.*')">
                            Minerai & Transports
                        </x-nav-link>
                    @endcan

                    @can('stocks.view')
                        <x-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')">
                            Stocks
                        </x-nav-link>

                        <x-nav-link :href="route('achats.index')" :active="request()->routeIs('achats.*')">
                            Achats
                        </x-nav-link>
                    @endcan

                    @hasanyrole('Administrateur|Chef de service')
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        Utilisateurs
                    </x-nav-link>
                    @endhasanyrole

                    <x-nav-link href="{{ url('/') }}">
                        Site public
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button style="border-color: #fed7aa;"
                                class="inline-flex items-center gap-2 px-3 py-2 border text-sm leading-4 font-medium rounded-md text-gray-700 bg-orange-50/40 hover:bg-orange-50 focus:outline-none transition ease-in-out duration-150 cursor-pointer">
                            <span>{{ Auth::user()->name }}</span>
                            @if(Auth::user()->roles->first())
                                <span style="background-color: #ffedd5; color: #9a3412;"
                                      class="text-xs font-semibold px-2 py-0.5 rounded-full">
                                    {{ Auth::user()->roles->first()->name }}
                                </span>
                            @endif

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Mon profil
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Déconnexion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        style="color: #7c2d12;"
                        class="inline-flex items-center justify-center p-2 rounded-md hover:bg-orange-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" style="background-color: #fff7f5; border-color: #fed7aa;" class="hidden sm:hidden border-t">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Tableau de bord
            </x-responsive-nav-link>

            @can('releves.view')
                <x-responsive-nav-link :href="route('releves.index')" :active="request()->routeIs('releves.*')">
                    Forages & Capteurs
                </x-responsive-nav-link>
            @endcan

            @can('transports.view')
                <x-responsive-nav-link :href="route('mouvements-minerai.index')" :active="request()->routeIs('mouvements-minerai.*')">
                    Minerai & Transports
                </x-responsive-nav-link>
            @endcan

            @can('stocks.view')
                <x-responsive-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')">
                    Stocks
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('achats.index')" :active="request()->routeIs('achats.*')">
                    Achats
                </x-responsive-nav-link>
            @endcan

            @hasanyrole('Administrateur|Chef de service')
            <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                Utilisateurs
            </x-responsive-nav-link>
            @endhasanyrole

            <x-responsive-nav-link href="{{ url('/') }}">
                Site public
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div style="border-color: #fed7aa;" class="pt-4 pb-1 border-t">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Mon profil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                        Déconnexion
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
