<x-layout title="Modifier le produit">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier « {{ $produit->nom }} »</h1>

    <form method="POST" action="{{ route('admin.produits.update', $produit) }}"
          class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4">
        @csrf @method('PUT')

        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
            <input id="nom" name="nom" type="text" value="{{ old('nom', $produit->nom) }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('nom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('description', $produit->description) }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="prix" class="block text-sm font-medium text-gray-700 mb-1">Prix (FCFA) *</label>
            <input id="prix" name="prix" type="number" step="0.01" min="0" value="{{ old('prix', $produit->prix) }}" required
                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('prix') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center">
            <input id="actif" name="actif" type="checkbox" value="1" @checked(old('actif', $produit->actif))
                   class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
            <label for="actif" class="ml-2 text-sm text-gray-700">Produit actif</label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Enregistrer
            </button>
            <a href="{{ route('admin.produits.index') }}"
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>
</x-layout>