<x-layout title="Configurer le produit">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Configurer « {{ $produit->nom }} »</h1>
        <p class="text-sm text-gray-500 mt-1">Chariot : {{ $chariot->nom }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4">
        {{-- Infos produit global --}}
        <div class="p-4 bg-gray-50 rounded-lg text-sm space-y-1">
            <div class="flex justify-between">
                <span class="text-gray-500">Prix global</span>
                <span class="font-medium text-gray-800">{{ number_format($produit->prix, 0, ',', ' ') }} F</span>
            </div>
            @if($produit->description)
                <div class="text-gray-500 text-xs pt-2 border-t border-gray-200">{{ $produit->description }}</div>
            @endif
        </div>

        <form method="POST" action="{{ route('gerant.produits.update', $produit) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label for="prix_override" class="block text-sm font-medium text-gray-700 mb-1">
                    Prix spécifique pour mon chariot (FCFA)
                </label>
                <input id="prix_override" name="prix_override" type="number" step="0.01" min="0"
                       value="{{ old('prix_override', $pivot?->prix_override) }}"
                       placeholder="Laisser vide pour utiliser le prix global"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <p class="mt-1 text-xs text-gray-500">Si vide → prix global ({{ number_format($produit->prix, 0, ',', ' ') }} F).</p>
                @error('prix_override') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center">
                <input id="disponible" name="disponible" type="checkbox" value="1"
                       @checked(old('disponible', $pivot?->disponible ?? true))
                       class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                <label for="disponible" class="ml-2 text-sm text-gray-700">Produit disponible sur mon chariot</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                    {{ $pivot ? 'Enregistrer' : 'Attacher et enregistrer' }}
                </button>
                <a href="{{ route('gerant.produits.index') }}"
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-layout>