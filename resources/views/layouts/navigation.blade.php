<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    @php
        // Liens du menu selon le rôle de l'utilisateur
        $liens = [['route' => 'catalog.index', 'actif' => 'catalog.*', 'label' => 'Catalogue']];
        if (auth()->check()) {
            array_unshift($liens, ['route' => 'dashboard', 'actif' => 'dashboard', 'label' => 'Tableau de bord']);
            if (auth()->user()->isTeacher()) {
                $liens[] = ['route' => 'teacher.courses.index', 'actif' => 'teacher.*', 'label' => 'Mes cours (enseignant)'];
            }
            if (auth()->user()->isStudent()) {
                $liens[] = ['route' => 'student.courses.index', 'actif' => 'student.courses.*', 'label' => 'Mes cours'];
                $liens[] = ['route' => 'student.grades.index', 'actif' => 'student.grades.*', 'label' => 'Mes notes'];
            }
            if (auth()->user()->isAdmin()) {
                $liens[] = ['route' => 'admin.users.index', 'actif' => 'admin.users.*', 'label' => 'Utilisateurs'];
                $liens[] = ['route' => 'admin.categories.index', 'actif' => 'admin.categories.*', 'label' => 'Catégories'];
                $liens[] = ['route' => 'admin.courses.index', 'actif' => 'admin.courses.*', 'label' => 'Modération'];
            }
            $nonLues = auth()->user()->unreadNotifications()->count();
        }
        $roles = ['admin' => 'Administrateur', 'enseignant' => 'Enseignant', 'etudiant' => 'Étudiant'];
    @endphp

    <!-- Menu principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? route('dashboard') : route('catalog.index') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-indigo-600" />
                        <span class="font-bold text-gray-800 hidden md:inline">E-Learning</span>
                    </a>
                </div>

                <!-- Liens -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($liens as $lien)
                        <x-nav-link :href="route($lien['route'])" :active="request()->routeIs($lien['actif'])">
                            {{ $lien['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <!-- Menu utilisateur -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <!-- Cloche des notifications -->
                    <a href="{{ route('notifications.index') }}" class="relative me-4 text-gray-500 hover:text-indigo-600" title="Notifications">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if ($nonLues > 0)
                            <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full px-1.5">{{ $nonLues }}</span>
                        @endif
                    </a>
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div class="text-right">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-indigo-600">{{ $roles[Auth::user()->role] ?? '' }}</div>
                                </div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Mon profil</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    Se déconnecter
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-indigo-600">Se connecter</a>
                    <a href="{{ route('register') }}" class="ms-4 text-sm bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">S'inscrire</a>
                @endauth
            </div>

            <!-- Bouton menu mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($liens as $lien)
                <x-responsive-nav-link :href="route($lien['route'])" :active="request()->routeIs($lien['actif'])">
                    {{ $lien['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('notifications.index')">Notifications ({{ $nonLues }})</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')">Mon profil</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            Se déconnecter
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')">Se connecter</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">S'inscrire</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>
