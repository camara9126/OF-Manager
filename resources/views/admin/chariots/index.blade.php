<x-layout title="Chariots">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Chariots</h1>
        <a href="{{ route('admin.chariots.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
            + Nouveau chariot
        </a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher par nom ou localisation..."
               class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <select name="statut" class="px-4 py-2 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected(request('statut') === 'actif')>Actifs</option>
            <option value="inactif" @selected(request('statut') === 'inactif')>Inactifs</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Filtrer</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Nom</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Localisation</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Gérants</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Statut</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($chariots as $chariot)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $chariot->nom }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $chariot->localisation }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $chariot->gerants_count }}</td>
                        <td class="px-4 py-3">
                            @if($chariot->actif)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Actif</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-600">Inactif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <a href="{{ route('admin.chariots.show', $chariot) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm">Voir</a>
                                <a href="{{ route('admin.chariots.edit', $chariot) }}"
                                   class="text-orange-600 hover:text-orange-800 text-sm">Modifier</a>
                                <form method="POST" action="{{ route('admin.chariots.destroy', $chariot) }}"
                                      onsubmit="return confirm('Supprimer ce chariot ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucun chariot trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $chariots->links() }}</div>
</x-layout>