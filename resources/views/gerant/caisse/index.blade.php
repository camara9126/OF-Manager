<x-layout title="Caisse">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Caisse</h1>
            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->chariot?->nom }}</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="date" name="date" value="{{ $date }}" max="{{ now()->toDateString() }}"
                   class="px-3 py-2 rounded-lg border border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Afficher</button>
        </form>
    </div>

    @if($clotureExistante)
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-sm">
            <p class="font-semibold text-green-800">✓ Clôture déclarée pour cette date</p>
            <p class="text-green-700 mt-1">Total ventes : {{ number_format($clotureExistante->total_ventes, 0, ',', ' ') }} F · Compté : {{ number_format($clotureExistante->montant_compte, 0, ',', ' ') }} F · Écart : {{ number_format($clotureExistante->ecart, 0, ',', ' ') }} F</p>
            <a href="{{ route('gerant.clotures.show', $clotureExistante) }}" class="inline-block mt-2 text-green-700 underline">Voir la clôture</a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Panier --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow p-4" x-data="panier({{ json_encode($produits) }})">
                <h2 class="font-semibold text-gray-800 mb-3">Nouveau ticket</h2>

                @if($clotureExistante)
                    <p class="text-sm text-gray-500">Clôture déjà déclarée. Ajout de vente désactivé.</p>
                @else
                    <select @change="ajouter($event.target.value); $event.target.value=''"
                            class="w-full px-3 py-2.5 rounded-lg border border-gray-300 text-sm mb-3">
                        <option value="">+ Ajouter un produit</option>
                        <template x-for="p in produits" :key="p.id">
                            <option :value="p.id" x-text="`${p.nom} — ${p.prix.toLocaleString()} F`"></option>
                        </template>
                    </select>

                    <div class="space-y-2 mb-3">
                        <template x-for="(ligne, index) in lignes" :key="index">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="flex-1 truncate" x-text="ligne.nom"></span>
                                <input type="number" min="1" x-model.number="ligne.quantite"
                                       @input="ligne.sousTotal = ligne.prix * ligne.quantite"
                                       class="w-16 px-2 py-1 rounded border border-gray-300 text-center">
                                <span class="w-24 text-right font-medium" x-text="`${(ligne.prix * ligne.quantite).toLocaleString()} F`"></span>
                                <button @click="lignes.splice(index, 1)" class="text-red-500 text-xs">✕</button>
                            </div>
                        </template>
                        <p x-show="lignes.length === 0" class="text-sm text-gray-500">Aucun produit.</p>
                    </div>

                    <div class="border-t border-gray-100 pt-3 mb-3 flex justify-between font-bold text-gray-800">
                        <span>Total</span>
                        <span x-text="`${total().toLocaleString()} F`"></span>
                    </div>

                    <form method="POST" action="{{ route('gerant.caisse.ventes.store') }}" @submit.prevent="submit">
                        @csrf
                        <input type="hidden" name="date_vente" value="{{ $date }}">
                        <template x-for="(ligne, index) in lignes" :key="index">
                            <div>
                                <input type="hidden" :name="`lignes[${index}][produit_id]`" :value="ligne.id">
                                <input type="hidden" :name="`lignes[${index}][quantite]`" :value="ligne.quantite">
                            </div>
                        </template>
                        <button type="submit" :disabled="lignes.length === 0"
                                class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg disabled:opacity-50">
                            Enregistrer la vente
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Liste ventes --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-semibold text-gray-800">Ventes du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</h2>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Total actif</p>
                        <p class="font-bold text-gray-800">{{ number_format($totalVentes, 0, ',', ' ') }} F</p>
                    </div>
                </div>

                @if($ventes->isEmpty())
                    <p class="text-sm text-gray-500 py-4 text-center">Aucune vente pour cette date.</p>
                @else
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($ventes as $vente)
                            <div @class([
                                'p-3 rounded-lg border',
                                'bg-white border-gray-100' => $vente->estActive(),
                                'bg-red-50 border-red-200' => $vente->estAnnulee(),
                                'bg-blue-50 border-blue-200' => $vente->estCloturee(),
                            ])>
                                <div class="flex justify-between items-start mb-1">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">#{{ $vente->id }} — {{ $vente->gerant?->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $vente->created_at->format('H:i') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-800">{{ number_format($vente->total, 0, ',', ' ') }} F</p>
                                        @if($vente->estAnnulee())
                                            <span class="text-xs text-red-600">Annulée</span>
                                        @elseif($vente->estCloturee())
                                            <span class="text-xs text-blue-600">Clôturée</span>
                                        @endif
                                    </div>
                                </div>
                                <ul class="text-xs text-gray-600 pl-1">
                                    @foreach($vente->lignes as $ligne)
                                        <li>{{ $ligne->quantite }}× {{ $ligne->produit_nom }} — {{ number_format($ligne->sous_total, 0, ',', ' ') }} F</li>
                                    @endforeach
                                </ul>
                                @if($vente->estActive() && !$clotureExistante)
                                    <form method="POST" action="{{ route('gerant.caisse.ventes.annuler', $vente) }}" class="mt-2"
                                          onsubmit="return confirm('Annuler cette vente ?');">
                                        @csrf
                                        <input type="hidden" name="motif_annulation" value="Erreur de saisie">
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">Annuler</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Bouton déclarer clôture --}}
            @if(!$clotureExistante && $totalVentes > 0)
                <div class="mt-4">
                    <a href="{{ route('gerant.clotures.create', ['date' => $date]) }}"
                       class="block w-full py-3 bg-green-600 hover:bg-green-700 text-white text-center font-semibold rounded-lg">
                        Déclarer la clôture ({{ number_format($totalVentes, 0, ',', ' ') }} F)
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function panier(produits) {
            return {
                produits,
                lignes: [],
                ajouter(id) {
                    if (!id) return;
                    const p = this.produits.find(x => x.id == id);
                    if (!p) return;
                    const existante = this.lignes.find(l => l.id == id);
                    if (existante) {
                        existante.quantite++;
                    } else {
                        this.lignes.push({ id: p.id, nom: p.nom, prix: p.prix, quantite: 1 });
                    }
                },
                total() {
                    return this.lignes.reduce((s, l) => s + l.prix * l.quantite, 0);
                },
                submit(e) {
                    if (this.lignes.length === 0) return;
                    e.target.submit();
                }
            };
        }
    </script>
</x-layout>