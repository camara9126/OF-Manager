<x-layout title="Mes clôtures">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Mes clôtures</h1>
            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->chariot?->nom }}</p>
        </div>
        <a href="{{ route('gerant.clotures.create') }}"
           class="inline-flex items-center justify-center px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
            + Nouvelle clôture
        </a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="mb-4 grid grid-cols-2 sm:grid-cols-4 gap-2">
        <select name="statut" class="col-span-2 sm:col-span-1 px-3 py-2.5 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous statuts</option>
            <option value="en_attente" @selected(request('statut') === 'en_attente')>En attente</option>
            <option value="validee" @selected(request('statut') === 'validee')>Validées</option>
            <option value="rejetee" @selected(request('statut') === 'rejetee')>Rejetées</option>
        </select>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}"
               class="px-3 py-2.5 rounded-lg border border-gray-300 text-sm">
        <input type="date" name="date_fin" value="{{ request('date_fin') }}"
               class="px-3 py-2.5 rounded-lg border border-gray-300 text-sm">
        <button type="submit" class="col-span-2 sm:col-span-1 px-4 py-2.5 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">
            Filtrer
        </button>
    </form>

    {{-- Mobile : cartes --}}
    <div class="md:hidden space-y-3">
        @forelse($clotures as $cloture)
            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $cloture->date_cloture->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $cloture->depenses_count }} dépense(s)</p>
                    </div>
                    <x-statut-badge :statut="$cloture->statut" />
                </div>
                <p class="text-lg font-bold text-gray-800 mb-3">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</p>
                <div class="flex gap-2">
                    <a href="{{ route('gerant.clotures.show', $cloture) }}"
                       class="flex-1 text-center px-3 py-2.5 bg-blue-50 text-blue-700 text-sm font-medium rounded-lg">Voir</a>
                    @if(in_array($cloture->statut, ['en_attente', 'rejetee']))
                        <a href="{{ route('gerant.clotures.edit', $cloture) }}"
                           class="flex-1 text-center px-3 py-2.5 bg-orange-50 text-orange-700 text-sm font-medium rounded-lg">Modifier</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500 text-sm">
                Aucune clôture enregistrée.
            </div>
        @endforelse
    </div>

    {{-- Desktop : tableau --}}
    <div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Date</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Montant</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Dépenses</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Statut</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clotures as $cloture)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $cloture->date_cloture->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-gray-600">{{ $cloture->depenses_count }}</td>
                        <td class="px-4 py-3"><x-statut-badge :statut="$cloture->statut" /></td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-3">
                                <a href="{{ route('gerant.clotures.show', $cloture) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                                @if(in_array($cloture->statut, ['en_attente', 'rejetee']))
                                    <a href="{{ route('gerant.clotures.edit', $cloture) }}" class="text-orange-600 hover:text-orange-800">Modifier</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucune clôture.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $clotures->links() }}</div>
</x-layout>