<x-layout title="Clôtures">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Toutes les clôtures</h1>

    {{-- Filtres --}}
    <form method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <select name="chariot_id" class="px-3 py-2 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous les chariots</option>
            @foreach($chariots as $chariot)
                <option value="{{ $chariot->id }}" @selected(request('chariot_id') == $chariot->id)>
                    {{ $chariot->nom }}
                </option>
            @endforeach
        </select>
        <select name="statut" class="px-3 py-2 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous les statuts</option>
            <option value="en_attente" @selected(request('statut') === 'en_attente')>En attente</option>
            <option value="validee" @selected(request('statut') === 'validee')>Validées</option>
            <option value="rejetee" @selected(request('statut') === 'rejetee')>Rejetées</option>
        </select>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}"
               class="px-3 py-2 rounded-lg border border-gray-300 text-sm">
        <input type="date" name="date_fin" value="{{ request('date_fin') }}"
               class="px-3 py-2 rounded-lg border border-gray-300 text-sm">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Filtrer</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Date</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Chariot</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Gérant</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Montant</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Statut</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clotures as $cloture)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $cloture->date_cloture->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $cloture->chariot?->nom ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $cloture->gerant?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-800 font-medium">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3"><x-statut-badge :statut="$cloture->statut" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.clotures.show', $cloture) }}"
                               class="text-blue-600 hover:text-blue-800 text-sm">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucune clôture trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $clotures->links() }}</div>
</x-layout>