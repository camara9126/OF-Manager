<x-layout title="Comptabilité">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Comptabilité</h1>

    {{-- Filtres --}}
    <form method="GET" class="mb-6 grid grid-cols-3 sm:grid-cols-3 gap-3">
        <select name="chariot_id" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
            <option value="">Tous les chariots</option>
            @foreach($chariots as $chariot)
                <option value="{{ $chariot->id }}" @selected($chariotId == $chariot->id)>{{ $chariot->nom }}</option>
            @endforeach
        </select>
        <select name="annee" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
            @forelse($tableauAnnuel as $row)
                <option value="{{ $row['annee'] }}" @selected($annee == $row['annee'])>{{ $row['annee'] }}</option>
            @empty
                <option value="{{ $anneeCourante }}">{{ $anneeCourante }}</option>
            @endforelse
        </select>
        <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Filtrer</button>
    </form>

    {{-- KPI principaux --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">CA TTC global</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($caGlobal['ttc'], 0, ',', ' ') }} F</p>
            <p class="text-xs text-gray-500 mt-1">HT {{ number_format($caGlobal['ht'], 0, ',', ' ') }} · TVA {{ number_format($caGlobal['tva'], 0, ',', ' ') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">Ce mois</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ number_format($caMois['ttc'], 0, ',', ' ') }} F</p>
            <p class="text-xs text-gray-500 mt-1">TVA {{ number_format($caMois['tva'], 0, ',', ' ') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">TVA à payer (global)</p>
            <p class="text-2xl font-bold {{ $tvaAPayer >= 0 ? 'text-red-600' : 'text-green-600' }} mt-1">
                {{ number_format($tvaAPayer, 0, ',', ' ') }} F
            </p>
            <p class="text-xs text-gray-500 mt-1">Collectée {{ number_format($tvaCollectee, 0, ',', ' ') }} − Récup. {{ number_format($tvaRecuperable, 0, ',', ' ') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">Bénéfice net (global)</p>
            <p class="text-2xl font-bold {{ $beneficeNetGlobal >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                {{ number_format($beneficeNetGlobal, 0, ',', ' ') }} F
            </p>
            <p class="text-xs text-gray-500 mt-1">CA TTC − Achats TTC − Dépenses</p>
        </div>
    </div>

    {{-- Synthèse année --}}
    <div class="bg-white rounded-xl shadow p-5 mb-8">
        <h2 class="font-semibold text-gray-800 mb-4">Synthèse {{ $annee }}</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-500 uppercase">CA TTC</p>
                <p class="font-bold text-gray-800">{{ number_format($caAnnee['ttc'], 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Achats TTC</p>
                <p class="font-bold text-gray-800">{{ number_format($achatsAnnee['ttc'], 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">TVA à payer</p>
                <p class="font-bold {{ $tvaAPayerAnnee >= 0 ? 'text-red-600' : 'text-green-600' }}">{{ number_format($tvaAPayerAnnee, 0, ',', ' ') }} F</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase">Bénéfice net</p>
                <p class="font-bold {{ $beneficeNetAnnee >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($beneficeNetAnnee, 0, ',', ' ') }} F</p>
            </div>
        </div>
    </div>

    {{-- Détail mensuel --}}
    <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
        <div class="p-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Détail mensuel — {{ $annee }}</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left font-semibold text-gray-600">Mois</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">CA TTC</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">CA TVA</th>
                        <!-- <th class="px-3 py-3 text-right font-semibold text-gray-600">Achats HT</th> -->
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">Achats TTC</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">Dépenses</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">TVA à payer</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">Bénéfice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($tableauMensuel as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 font-medium">{{ $row['mois'] }}</td>
                            <td class="px-3 py-3 text-right">{{ number_format($row['ca_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right text-orange-600">{{ number_format($row['ca_tva'], 0, ',', ' ') }} F</td>
                            <!-- <td class="px-3 py-3 text-right">{{ number_format($row['achats_ht'], 0, ',', ' ') }} F</td> -->
                            <td class="px-3 py-3 text-right">{{ number_format($row['achats_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right font-medium {{ $row['tva_a_payer'] >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($row['tva_a_payer'], 0, ',', ' ') }} F
                            </td>
                            <td class="px-3 py-3 text-right font-semibold {{ $row['benefice'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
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
                        <th class="px-3 py-3 text-left font-semibold text-gray-600">Année</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">CA TTC</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">CA TVA</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">Achats TTC</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">TVA à payer</th>
                        <th class="px-3 py-3 text-right font-semibold text-gray-600">Bénéfice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tableauAnnuel as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 font-medium">{{ $row['annee'] }}</td>
                            <td class="px-3 py-3 text-right">{{ number_format($row['ca_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right text-orange-600">{{ number_format($row['ca_tva'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right">{{ number_format($row['achats_ttc'], 0, ',', ' ') }} F</td>
                            <td class="px-3 py-3 text-right font-medium {{ $row['tva_a_payer'] >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($row['tva_a_payer'], 0, ',', ' ') }} F
                            </td>
                            <td class="px-3 py-3 text-right font-semibold {{ $row['benefice'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($row['benefice'], 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-500">Aucune donnée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>