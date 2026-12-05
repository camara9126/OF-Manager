<x-layout title="Gérants">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Gérants</h1>
        <a href="{{ route('admin.gerants.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
            + Nouveau gérant
        </a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher par nom ou email..."
               class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <select name="chariot_id" class="px-4 py-2 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous les chariots</option>
            @foreach($chariots as $chariot)
                <option value="{{ $chariot->id }}" @selected(request('chariot_id') == $chariot->id)>
                    {{ $chariot->nom }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Filtrer</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Nom</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Email</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Chariot</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($gerants as $gerant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $gerant->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $gerant->email }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $gerant->chariot?->nom ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <a href="{{ route('admin.gerants.edit', $gerant) }}"
                                   class="text-orange-600 hover:text-orange-800 text-sm">Modifier</a>
                                <button type="button"
                                        onclick="document.getElementById('reset-{{ $gerant->id }}').classList.toggle('hidden')"
                                        class="text-blue-600 hover:text-blue-800 text-sm">Reset MDP</button>
                                <form method="POST" action="{{ route('admin.gerants.destroy', $gerant) }}"
                                      onsubmit="return confirm('Supprimer ce gérant ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                                </form>
                            </div>

                            {{-- Formulaire reset password (caché par défaut) --}}
                            <div id="reset-{{ $gerant->id }}" class="hidden mt-3 p-3 bg-gray-50 rounded-lg text-left">
                                <form method="POST" action="{{ route('admin.gerants.reset-password', $gerant) }}" class="space-y-2">
                                    @csrf
                                    <input type="password" name="password" placeholder="Nouveau mot de passe" required
                                           class="w-full px-3 py-2 rounded border border-gray-300 text-sm">
                                    <input type="password" name="password_confirmation" placeholder="Confirmer" required
                                           class="w-full px-3 py-2 rounded border border-gray-300 text-sm">
                                    <button type="submit"
                                            class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded">
                                        Réinitialiser
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Aucun gérant trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $gerants->links() }}</div>
</x-layout>