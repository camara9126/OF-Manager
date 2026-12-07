@props(['title' => 'Gestion Chariots'])

<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('images/logo.png') }}">
</head>
<body class="h-full">
    <div class="min-h-full">
        <nav x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between items-center">
                    {{-- Logo --}}
                    <a href="{{ url('/') }}" class="text-lg font-bold text-orange-600 shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto inline-block mr-2">
                         <span class="hidden xs:inline">Gestion Chariots</span>
                    </a>

                    {{-- Liens desktop --}}
                    <div class="hidden md:flex items-center gap-6">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dashboard</a>
                            <a href="{{ route('admin.chariots.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Chariots</a>
                            <a href="{{ route('admin.gerants.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Gérants</a>
                            <a href="{{ route('admin.produits.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Produits</a>
                            <a href="{{ route('admin.clotures.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Clôtures</a>
                            <a href="{{ route('admin.achats.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Achats</a>
                            <a href="{{ route('admin.depenses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Dépenses</a>
                            <a href="{{ route('admin.comptabilite.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Comptabilité</a>
                        @else
                            <a href="{{ route('gerant.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Dashboard</a>
                            <a href="{{ route('gerant.caisse.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Caisse</a>
                            <a href="{{ route('gerant.produits.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Produits</a>
                            <a href="{{ route('gerant.clotures.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Mes Clôtures</a>
                            
                            <!-- <a href="{{ route('gerant.comptabilite.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Comptabilité</a> -->
                        @endif
                    </div>

                    {{-- Actions droite --}}
                    <div class="flex items-center gap-2">
                        {{-- Notifications admin --}}
                        @if(auth()->user()->isAdmin())
                            @php $nonLues = auth()->user()->unreadNotifications()->count(); @endphp
                            <a href="{{ route('admin.notifications.index') }}" class="relative text-gray-600 hover:text-gray-900 text-xl p-2" aria-label="Notifications">
                                🔔
                                @if($nonLues > 0)
                                    <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ $nonLues }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        {{-- Déconnexion desktop --}}
                        <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">Déconnexion</button>
                        </form>

                        {{-- Burger mobile --}}
                        <button @click="open = !open" class="md:hidden text-gray-700 p-2 -mr-1" aria-label="Menu">
                            <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Menu mobile --}}
                <div x-show="open" x-cloak x-transition @click.outside="open = false" class="md:hidden pb-3 border-t border-gray-100">
                    <div class="flex flex-col pt-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Dashboard</a>
                            <a href="{{ route('admin.chariots.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Chariots</a>
                            <a href="{{ route('admin.gerants.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Gérants</a>
                            <a href="{{ route('admin.produits.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Produits</a>
                            <a href="{{ route('admin.clotures.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Clôtures</a>
                            <a href="{{ route('admin.achats.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Achats</a>
                            <a href="{{ route('admin.depenses.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Dépenses</a>
                            <a href="{{ route('admin.comptabilite.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Comptabilité</a>
                        @else
                            <a href="{{ route('gerant.dashboard') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Dashboard</a>
                            <a href="{{ route('gerant.caisse.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Caisse</a>
                            <a href="{{ route('gerant.produits.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Produits</a>
                            <a href="{{ route('gerant.clotures.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Mes clôtures</a>
                            <!-- <a href="{{ route('gerant.comptabilite.index') }}" class="px-3 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded">Comptabilité</a> -->
                        @endif
                        <div class="px-3 py-3 border-t border-gray-100 mt-1">
                            <p class="text-xs text-gray-500 mb-2">{{ auth()->user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Déconnexion</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg text-sm">{{ session('error') }}</div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>