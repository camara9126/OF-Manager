<x-layout title="Achats">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Achats</h1>
        <a href="{{ route('admin.achats.create') }}"
           class="inline-flex items-center justify-center px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
            + Nouvel achat
        </a>
    </div>

    {{-- Totaux --}}
    <div class="grid grid-cols-3 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Total HT (page)</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ number_format($totaux['ht'], 0, ',', ' ') }} F</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">TVA</p>
            <p class="text-xl font-bold text-orange-600 mt-1">{{ number_format($totaux['tva'], 0, ',', ' ') }} F</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Total TTC (page)</p>
            <p class="text-xl font-bold text-blue-600 mt-1">{{ number_format($totaux['ttc'], 0, ',', ' ') }} F</p>
        </div>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="recherche" value="{{ request('recherche') }}" placeholder="Libellé ou fournisseur..."
               class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
        <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="px-3 py-2.5 rounded-lg border border-gray-300 text-sm">
        <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="px-3 py-2.5 rounded-lg border border-gray-300 text-sm">
        <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Filtrer</button>
    </form>

    {{-- Mobile : cartes --}}
    <div class="md:hidden space-y-3">
        @forelse($achats as $achat)
            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $achat->libelle }}</p>
                        <p class="text-xs text-gray-500">{{ $achat->date_achat->format('d/m/Y') }} · {{ $achat->fournisseur ?? '—' }}</p>
                    </div>
                    <span class="font-bold text-gray-800">{{ number_format($achat->montant_ttc, 0, ',', ' ') }} F</span>
                </div>
                <p class="text-xs text-gray-500">HT {{ number_format($achat->montant_ht, 0, ',', ' ') }} · TVA {{ number_format($achat->taux_tva, 0) }}% = {{ number_format($achat->montant_tva, 0, ',', ' ') }}</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.achats.edit', $achat) }}" class="flex-1 text-center px-3 py-2.5 bg-orange-50 text-orange-700 text-sm font-medium rounded-lg">Modifier</a>
                    <form method="POST" action="{{ route('admin.achats.destroy', $achat) }}" onsubmit="return confirm('Supprimer ?');" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-3 py-2.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500 text-sm">Aucun achat.</div>
        @endforelse
    </div>

    {{-- Desktop : tableau --}}
    <div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Date</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Libellé</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Fournisseur</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">HT</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">TVA</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">TTC</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($achats as $achat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $achat->date_achat->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $achat->libelle }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $achat->fournisseur ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($achat->montant_ht, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right text-orange-600">{{ number_format($achat->montant_tva, 0, ',', ' ') }} F <span class="text-xs text-gray-500">({{ number_format($achat->taux_tva, 0) }}%)</span></td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($achat->montant_ttc, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-3">
                                <a href="{{ route('admin.achats.edit', $achat) }}" class="text-orange-600 hover:text-orange-800">Modifier</a>
                                <form method="POST" action="{{ route('admin.achats.destroy', $achat) }}" onsubmit="return confirm('Supprimer ?');" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Aucun achat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $achats->links() }}</div>
</x-layout>