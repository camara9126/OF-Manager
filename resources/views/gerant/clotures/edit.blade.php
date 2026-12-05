<x-layout title="Modifier la clôture">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">Modifier la clôture du {{ $cloture->date_cloture->format('d/m/Y') }}</h1>

    @if($cloture->estRejetee())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-sm">
            <p class="font-semibold text-red-800">Clôture rejetée par l'admin</p>
            @if($cloture->motif_rejet)
                <p class="text-red-700 mt-1">Motif : {{ $cloture->motif_rejet }}</p>
            @endif
            <p class="text-red-600 mt-2">Corrigez puis enregistrez : la clôture repassera en attente de validation.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('gerant.clotures.update', $cloture) }}"
          class="bg-white rounded-xl shadow p-4 sm:p-6 max-w-2xl space-y-4">
        @csrf @method('PUT')

        <div>
            <label for="date_cloture" class="block text-sm font-medium text-gray-700 mb-1">Date de la clôture *</label>
            <input id="date_cloture" name="date_cloture" type="date"
                   max="{{ now()->toDateString() }}"
                   value="{{ old('date_cloture', $cloture->date_cloture->toDateString()) }}" required
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('date_cloture') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="montant_caisse" class="block text-sm font-medium text-gray-700 mb-1">Montant en caisse (FCFA) *</label>
            <input id="montant_caisse" name="montant_caisse" type="number" step="0.01" min="0"
                   value="{{ old('montant_caisse', $cloture->montant_caisse) }}" required
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            @error('montant_caisse') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
            <textarea id="commentaire" name="commentaire" rows="2"
                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('commentaire', $cloture->commentaire) }}</textarea>
            @error('commentaire') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Dépenses --}}
        @php
            $depensesInitiales = old('depenses', $cloture->depenses->map(fn($d) => [
                'libelle' => $d->libelle,
                'montant' => $d->montant,
            ])->toArray());
        @endphp

        <div x-data="depensesForm({{ json_encode($depensesInitiales) }})">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium text-gray-700">Dépenses (optionnel)</label>
                <button type="button" @click="ajouter"
                        class="text-sm text-orange-600 hover:text-orange-800 font-medium">+ Ajouter une dépense</button>
            </div>

            <template x-for="(depense, index) in depenses" :key="index">
                <div class="flex flex-col sm:flex-row gap-2 mb-2">
                    <input type="text" :name="`depenses[${index}][libelle]`" x-model="depense.libelle"
                           placeholder="Libellé"
                           class="flex-1 px-3 py-2 rounded border border-gray-300 text-sm">
                    <input type="number" step="0.01" min="0" :name="`depenses[${index}][montant]`" x-model="depense.montant"
                           placeholder="Montant"
                           class="w-full sm:w-40 px-3 py-2 rounded border border-gray-300 text-sm">
                    <button type="button" @click="supprimer(index)"
                            class="px-3 py-2 text-red-600 hover:text-red-800 text-sm">✕</button>
                </div>
            </template>

            <p x-show="depenses.length === 0" class="text-sm text-gray-500">Aucune dépense.</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="w-full sm:w-auto px-4 py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Enregistrer
            </button>
            <a href="{{ route('gerant.clotures.show', $cloture) }}"
               class="w-full sm:w-auto px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg">
                Annuler
            </a>
        </div>
    </form>

    <script>
        function depensesForm(initial) {
            return {
                depenses: initial.length ? initial : [],
                ajouter() { this.depenses.push({ libelle: '', montant: '' }); },
                supprimer(index) { this.depenses.splice(index, 1); }
            };
        }
    </script>
</x-layout>