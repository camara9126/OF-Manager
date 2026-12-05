<x-layout title="Dashboard Gérant">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Bonjour {{ auth()->user()->name }} 👋</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $chariot->nom }} — {{ $chariot->localisation }}</p>
    </div>

    {{-- Action rapide --}}
    @if($clotureAujourdhui)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
            <p class="text-sm text-green-800 font-semibold">✓ Clôture du jour déclarée</p>
            <p class="text-lg text-green-900 font-bold mt-1">{{ number_format($clotureAujourdhui->montant_caisse, 0, ',', ' ') }} F</p>
            <div class="flex items-center gap-3 mt-3">
                <x-statut-badge :statut="$clotureAujourdhui->statut" />
                <a href="{{ route('gerant.clotures.show', $clotureAujourdhui) }}"
                   class="text-sm text-green-700 font-medium underline">Voir le détail</a>
            </div>
        </div>
    @else
        <a href="{{ route('gerant.clotures.create') }}"
           class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-semibold py-4 rounded-xl mb-6">
            + Déclarer la clôture du jour
        </a>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <p class="text-xs text-gray-500 uppercase">En attente</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">{{ $stats['en_attente'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <p class="text-xs text-gray-500 uppercase">Validées</p>
            <p class="text-xl font-bold text-green-600 mt-1">{{ $stats['validees'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <p class="text-xs text-gray-500 uppercase">Rejetées</p>
            <p class="text-xl font-bold text-red-600 mt-1">{{ $stats['rejetees'] }}</p>
        </div>
    </div>

    {{-- Dernières clôtures --}}
    <div class="bg-white rounded-xl shadow p-4">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-semibold text-gray-800">Mes dernières clôtures</h2>
            <a href="{{ route('gerant.clotures.index') }}" class="text-sm text-orange-600 hover:text-orange-800">Tout voir</a>
        </div>
        @if($dernieresClotures->isEmpty())
            <p class="text-sm text-gray-500 py-4 text-center">Aucune clôture pour l'instant.</p>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach($dernieresClotures as $cloture)
                    <li class="py-3 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $cloture->date_cloture->format('d/m/Y') }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</p>
                        </div>
                        <x-statut-badge :statut="$cloture->statut" />
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layout>