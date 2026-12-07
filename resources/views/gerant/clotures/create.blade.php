<x-layout title="Nouvelle clôture">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Nouvelle clôture</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('gerant.clotures.store') }}"
          class="bg-white rounded-xl shadow p-4 sm:p-6 max-w-2xl space-y-4">
        @csrf

        <div>
            <label for="date_cloture" class="block text-sm font-medium text-gray-700 mb-1">Date de la clôture *</label>
            <input id="date_cloture" name="date_cloture" type="date"
                   max="{{ now()->toDateString() }}"
                   value="{{ old('date_cloture', now()->toDateString()) }}" required
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            <p class="mt-1 text-xs text-gray-500">Vous pouvez déclarer pour aujourd'hui ou un jour passé.</p>
            @error('date_cloture') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="p-4 bg-blue-50 rounded-lg text-sm mb-4">
            <div class="flex justify-between">
                <span class="text-blue-800">Total ventes du jour (calculé)</span>
                <span class="font-bold text-blue-900">{{ number_format($totalVentes ?? 0, 0, ',', ' ') }} F</span>
            </div>
        </div>

        <div>
            <label for="montant_compte" class="block text-sm font-medium text-gray-700 mb-1">Montant compté en caisse (FCFA) *</label>
            <input id="montant_compte" name="montant_compte" type="number" step="0.01" min="0"
                value="{{ old('montant_compte', $totalVentes) }}" required
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            <p class="mt-1 text-xs text-gray-500">Saisissez le montant physique compté. Un écart sera calculé.</p>
            @error('montant_compte') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
            <textarea id="commentaire" name="commentaire" rows="2"
                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('commentaire') }}</textarea>
            @error('commentaire') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Dépenses dynamiques (Alpine.js) --}}
        <div x-data="depensesForm({{ json_encode(old('depenses', [])) }})">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700">Dépenses (optionnel)</label>
                <button type="button" @click="ajouter"
                        class="text-sm text-orange-600 hover:text-orange-800 font-medium">+ Ajouter une dépense</button>
            </div>

            <template x-for="(depense, index) in depenses" :key="index">
                <div class="flex flex-col sm:flex-row gap-2 mb-2">
                    <input type="text" :name="`depenses[${index}][libelle]`" x-model="depense.libelle"
                           placeholder="Libellé (ex : transport)"
                           class="flex-1 px-3 py-2 rounded border border-gray-300 text-sm">
                    <input type="number" step="0.01" min="0" :name="`depenses[${index}][montant]`" x-model="depense.montant"
                           placeholder="Montant"
                           class="w-full sm:w-40 px-3 py-2 rounded border border-gray-300 text-sm">
                    <button type="button" @click="supprimer(index)"
                            class="px-3 py-2 text-red-600 hover:text-red-800 text-sm">✕</button>
                </div>
            </template>

            <p x-show="depenses.length === 0" class="text-sm text-gray-500">Aucune dépense ajoutée.</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="w-full sm:w-auto px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Enregistrer la clôture
            </button>
            <a href="{{ route('gerant.clotures.index') }}"
               class="w-full sm:w-auto px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>

    <script>
        function depensesForm(initial) {
            return {
                depenses: initial.length ? initial : [],
                ajouter() {
                    this.depenses.push({ libelle: '', montant: '' });
                },
                supprimer(index) {
                    this.depenses.splice(index, 1);
                }
            };
        }
    </script>
</x-layout>