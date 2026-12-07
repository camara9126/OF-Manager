<x-layout title="Clôture du {{ $cloture->date_cloture->format('d/m/Y') }}">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Clôture du {{ $cloture->date_cloture->format('d/m/Y') }}</h1>
        <a href="{{ route('gerant.clotures.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Retour</a>
    </div>

    @if($cloture->estRejetee() && $cloture->motif_rejet)
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-sm">
            <p class="font-semibold text-red-800">Motif du rejet</p>
            <p class="text-red-700 mt-1">{{ $cloture->motif_rejet }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Détails</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Statut</dt>
                    <dd><x-statut-badge :statut="$cloture->statut" /></dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Montant en caisse</dt>
                    <dd class="font-semibold text-gray-800">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Total ventes (calculé)</dt>
                    <dd class="text-gray-800">{{ number_format($cloture->total_ventes, 0, ',', ' ') }} F</dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Montant compté</dt>
                    <dd class="text-gray-800">{{ number_format($cloture->montant_compte, 0, ',', ' ') }} F</dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Écart</dt>
                    <dd class="{{ $cloture->ecart == 0 ? 'text-green-700' : 'text-red-700' }} font-semibold">
                        {{ number_format($cloture->ecart, 0, ',', ' ') }} F
                    </dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Déclaré par</dt><dd class="text-gray-800">{{ $cloture->gerant?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Déclaré le</dt><dd class="text-gray-800">{{ $cloture->created_at->format('d/m/Y H:i') }}</dd></div>
                @if($cloture->valide_le)
                    <div class="flex justify-between"><dt class="text-gray-500">Validé par</dt><dd class="text-gray-800">{{ $cloture->validateur?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Validé le</dt><dd class="text-gray-800">{{ $cloture->valide_le->format('d/m/Y H:i') }}</dd></div>
                @endif
            </dl>
            @if($cloture->commentaire)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 mb-1">Commentaire</p>
                    <p class="text-sm text-gray-800">{{ $cloture->commentaire }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Dépenses ({{ $cloture->depenses->count() }})</h2>
            @if($cloture->depenses->isEmpty())
                <p class="text-sm text-gray-500">Aucune dépense déclarée.</p>
            @else
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach($cloture->depenses as $depense)
                        <li class="py-2 flex justify-between">
                            <span class="text-gray-800">{{ $depense->libelle }}</span>
                            <span class="text-gray-600">{{ number_format($depense->montant, 0, ',', ' ') }} F</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @if(in_array($cloture->statut, ['en_attente', 'rejetee']))
        <div class="mt-6">
            <a href="{{ route('gerant.clotures.edit', $cloture) }}"
               class="inline-flex px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg">
                Modifier cette clôture
            </a>
        </div>
    @endif
</x-layout>