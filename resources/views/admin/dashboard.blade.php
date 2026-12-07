<x-layout title="Dashboard Admin">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tableau de bord</h1>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Chariots actifs</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['chariots_actifs'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Gérants</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['gerants'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Clôtures du jour</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['clotures_du_jour'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">En attente</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ $stats['clotures_en_attente'] }}</p>
        </div>
    </div>


    {{-- Widgets compta --}}
    <div class="grid grid-cols-3 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('admin.comptabilite.index') }}" class="bg-white rounded-xl shadow p-4 hover:shadow-md transition">
            <p class="text-xs text-gray-500 uppercase">CA global</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ number_format($comptaStats['ca_global'], 0, ',', ' ') }} F</p>
        </a>
        <a href="{{ route('admin.comptabilite.index') }}" class="bg-white rounded-xl shadow p-4 hover:shadow-md transition">
            <p class="text-xs text-gray-500 uppercase">CA ce mois</p>
            <p class="text-xl font-bold text-orange-600 mt-1">{{ number_format($comptaStats['ca_mois'], 0, ',', ' ') }} F</p>
        </a>
        <a href="{{ route('admin.comptabilite.index') }}" class="bg-white rounded-xl shadow p-4 hover:shadow-md transition">
            <p class="text-xs text-gray-500 uppercase">TVA à payer</p>
            <p class="text-xl font-bold {{ $comptaStats['tva_a_payer'] >= 0 ? 'text-red-600' : 'text-green-600' }} mt-1">
                {{ number_format($comptaStats['tva_a_payer'], 0, ',', ' ') }} F
            </p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Chariots sans clôture aujourd'hui --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Chariots sans clôture aujourd'hui ({{ $chariotsSansCloture->count() }})</h2>
            @if($chariotsSansCloture->isEmpty())
                <p class="text-sm text-green-600">✓ Tous les chariots actifs ont déclaré.</p>
            @else
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach($chariotsSansCloture as $chariot)
                        <li class="py-2 flex justify-between">
                            <span class="text-gray-800">{{ $chariot->nom }}</span>
                            <span class="text-gray-500">{{ $chariot->localisation }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Dernières en attente --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Dernières clôtures en attente</h2>
            @if($dernieresEnAttente->isEmpty())
                <p class="text-sm text-gray-500">Aucune clôture en attente.</p>
            @else
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach($dernieresEnAttente as $cloture)
                        <li class="py-2 flex justify-between items-center">
                            <div>
                                <a href="{{ route('admin.clotures.show', $cloture) }}" class="text-gray-800 hover:text-orange-600 font-medium">
                                    {{ $cloture->chariot?->nom }} — {{ $cloture->date_cloture->format('d/m/Y') }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $cloture->gerant?->name }}</p>
                            </div>
                            <span class="text-gray-800 font-medium">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-layout>