<x-layout title="Ma comptabilité">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Ma comptabilité</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $chariot->nom }} — {{ $chariot->localisation }}</p>
    </div>

    {{-- Filtre année --}}
    <form method="GET" class="mb-6 flex gap-3">
        <select name="annee" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
            @forelse($tableauAnnuel as $row)
                <option value="{{ $row['annee'] }}" @selected($annee == $row['annee'])>{{ $row['annee'] }}</option>
            @empty
                <option value="{{ $anneeCourante }}">{{ $anneeCourante }}</option>
            @endforelse
        </select>
        <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Afficher</button>
    </form>

    {{-- KPI --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">CA TTC global</p>
            <p class="text-lg sm:text-2xl font-bold text-gray-800 mt-1">{{ number_format($caGlobal['ttc'], 0, ',', ' ') }} F</p>
            <p class="text-xs text-gray-500 mt-1">HT {{ number_format($caGlobal['ht'], 0, ',', ' ') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Ce mois</p>
            <p class="text-lg sm:text-2xl font-bold text-orange-600 mt-1">{{ number_format($caMois['ttc'], 0, ',', ' ') }} F</p>
            <p class="text-xs text-gray-500 mt-1">HT {{ number_format($caMois['ht'], 0, ',', ' ') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Dépenses (global)</p>
            <p class="text-lg sm:text-2xl font-bold text-red-600 mt-1">{{ number_format($depensesGlobal, 0, ',', ' ') }} F</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4">
            <p class="text-xs text-gray-500 uppercase">Bénéfice net (global)</p>
            <p class="text-lg sm:text-2xl font-bold {{ $beneficeGlobal >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                {{ number_format($beneficeGlobal, 0, ',', ' ') }} F
            </p>
            <p class="text-xs text-gray-500 mt-1">CA HT − Dépenses</p>
        </div>
    </div>

    {{-- Synthèse année --}}
    <div class="bg-white rounded-xl shadow p-5 mb-8">
        <h2 class="font-semibold text-gray-800 mb-4">Synthèse {{ $annee }}</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-500 uppercase">CA HT</p>
                <p class="font-bold text-gray-800">{{ number_format($caAnnee['ht'], 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">CA TVA</p>
                <p class="font-bold text-orange-600">{{ number_format($caAnnee['tva'], 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Dépenses</p>
                <p class="font-bold text-red-600">{{ number_format($depensesAnnee, 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Bénéfice net</p>
                <p class="font-bold {{ $beneficeAnnee >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($beneficeAnnee, 0, ',', ' ') }} F</p>
            </div>
        </div>
    </div>

    {{-- Détail mensuel --}}
    <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
        <div class="p-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Détail mensuel — {{ $annee }}</h2>
        </div>

        {{-- Mobile : cartes --}}
        <div class="md:hidden divide-y divide-gray-100">
            @php $aDesDonnees = collect($tableauMensuel)->where('a_activite', true)->count() > 0; @endphp
            @if($aDesDonnees)
                @foreach($tableauMensuel as $row)
                    @if($row['a_activite'])
                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-semibold text-gray-800">{{ $row['mois'] }}</span>
                                <span class="text-sm font-bold {{ $row['benefice'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ number_format($row['benefice'], 0, ',', ' ') }} F
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-2 text-xs">
                                <div>
                                    <span class="text-gray-500">CA HT</span>
                                    <p class="font-medium text-gray-800">{{ number_format($row['ca_ht'], 0, ',', ' ') }} F</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">TVA</span>
                                    <p class="font-medium text-orange-600">{{ number_format($row['ca_tva'], 0, ',', ' ') }} F</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Dépenses</span>
                                    <p class="font-medium text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <p class="p-8 text-center text-gray-500 text-sm">Aucune activité pour {{ $annee }}.</p>
            @endif
        </div>

        {{-- Desktop : tableau --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Mois</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA HT</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA TVA</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA TTC</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Dépenses</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Bénéfice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($tableauMensuel as $row)
                        <tr class="{{ $row['a_activite'] ? 'hover:bg-gray-50' : 'text-gray-400' }}">
                            <td class="px-4 py-3 font-medium">{{ $row['mois'] }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['ca_ht'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-orange-600">{{ number_format($row['ca_tva'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['ca_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $row['benefice'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($row['benefice'], 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Détail annuel --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Détail annuel</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Année</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA HT</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA TVA</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">CA TTC</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Dépenses</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Bénéfice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tableauAnnuel as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $row['annee'] }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['ca_ht'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-orange-600">{{ number_format($row['ca_tva'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['ca_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $row['benefice'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($row['benefice'], 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucune donnée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>