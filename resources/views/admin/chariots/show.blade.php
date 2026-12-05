<x-layout title="Chariot — {{ $chariot->nom }}">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">{{ $chariot->nom }}</h1>
        <a href="{{ route('admin.chariots.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Retour</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Infos --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Informations</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Localisation</dt><dd class="text-gray-800">{{ $chariot->localisation }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Statut</dt>
                    <dd>
                        @if($chariot->actif)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Actif</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-600">Inactif</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Créé par</dt><dd class="text-gray-800">{{ $chariot->createur?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Créé le</dt><dd class="text-gray-800">{{ $chariot->created_at->format('d/m/Y H:i') }}</dd></div>
            </dl>
        </div>

        {{-- Gérants --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Gérants ({{ $chariot->gerants->count() }})</h2>
            @if($chariot->gerants->isEmpty())
                <p class="text-sm text-gray-500">Aucun gérant assigné.</p>
            @else
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach($chariot->gerants as $gerant)
                        <li class="py-2 flex justify-between">
                            <span class="text-gray-800">{{ $gerant->name }}</span>
                            <span class="text-gray-500">{{ $gerant->email }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Dernières clôtures --}}
        <div class="bg-white rounded-xl shadow p-6 lg:col-span-2">
            <h2 class="font-semibold text-gray-800 mb-4">10 dernières clôtures</h2>
            @if($chariot->clotures->isEmpty())
                <p class="text-sm text-gray-500">Aucune clôture enregistrée.</p>
            @else
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-600 border-b">
                        <tr>
                            <th class="py-2">Date</th>
                            <th class="py-2">Montant caisse</th>
                            <th class="py-2">Gérant</th>
                            <th class="py-2">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($chariot->clotures as $cloture)
                            <tr>
                                <td class="py-2">{{ $cloture->date_cloture->format('d/m/Y') }}</td>
                                <td class="py-2">{{ number_format($cloture->montant_caisse, 0, ',', ' ') }} F</td>
                                <td class="py-2">{{ $cloture->gerant?->name ?? '—' }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $cloture->estEnAttente(),
                                            'bg-green-100 text-green-700' => $cloture->estValidee(),
                                            'bg-red-100 text-red-700' => $cloture->estRejetee(),
                                        ])">
                                        {{ ucfirst(str_replace('_', ' ', $cloture->statut)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-layout>