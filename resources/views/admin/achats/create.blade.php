<x-layout title="Nouvel achat">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Nouvel achat</h1>
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.achats.store') }}"
          class="bg-white rounded-xl shadow p-4 sm:p-6 max-w-2xl space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="date_achat" class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                <input id="date_achat" name="date_achat" type="date" max="{{ now()->toDateString() }}"
                       value="{{ old('date_achat', now()->toDateString()) }}" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
                @error('date_achat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="fournisseur" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                <input id="fournisseur" name="fournisseur" type="text" value="{{ old('fournisseur') }}"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
                @error('fournisseur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">Libellé *</label>
            <input id="libelle" name="libelle" type="text" value="{{ old('libelle') }}" required
                   placeholder="Ex : Stock burgers, pain, boissons..."
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
            @error('libelle') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="categorie" class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
            <input id="categorie" name="categorie" type="text" value="{{ old('categorie') }}"
                   placeholder="Ex : Marchandise, Fourniture, Équipement..."
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
            @error('categorie') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="montant_ttc" class="block text-sm font-medium text-gray-700 mb-1">Montant TTC (FCFA) *</label>
                <input id="montant_ttc" name="montant_ttc" type="number" step="0.01" min="0" value="{{ old('montant_ht') }}" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
                @error('montant_ttc') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="taux_tva" class="block text-sm font-medium text-gray-700 mb-1">Taux TVA (%) *</label>
                <input id="taux_tva" name="taux_tva" type="number" step="0.01" min="0" max="100" value="{{ old('taux_tva', 18) }}" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500">
                @error('taux_tva') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="w-full sm:w-auto px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Enregistrer
            </button>
            <a href="{{ route('admin.achats.index') }}" class="w-full sm:w-auto px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg text-center">
                Annuler
            </a>
        </div>
    </form>
</x-layout>