<x-layout title="Ma comptabilité">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Ma comptabilité</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $chariot->nom }} — {{ $chariot->localisation }}</p>
    </div>

    {{-- Sélecteur d'année --}}
    <form method="GET" class="mb-6 flex gap-3">
        <select name="annee" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm">
            @foreach($tableauAnnuel as $row)
                <option value="{{ $row['annee'] }}" @selected($annee == $row['annee'])>{{ $row['annee'] }}</option>
            @endforeach
            @if(empty($tableauAnnuel))
                <option value="{{ $anneeCourante }}">{{ $anneeCourante }}</option>
            @endif
        </select>
        <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Afficher</button>
    </form>

    {{-- Cartes --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">Total encaissé</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">{{ number_format($totalGlobal, 0, ',', ' ') }} F</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">Mois en cours</p>
            <p class="text-2xl font-bold text-orange-600 mt-2">{{ number_format($totalMois, 0, ',', ' ') }} F</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-xs text-gray-500 uppercase">Année {{ $anneeCourante }}</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">{{ number_format($totalAnnee, 0, ',', ' ') }} F</p>
        </div>
    </div>

    {{-- Tableau mensuel (cartes sur mobile) --}}
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">
        <div class="p-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Détail mensuel — {{ $annee }}</h2>
        </div>

        {{-- Mobile : cartes --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($tableauMensuel as $row)
                @if($row['nb_clotures'] > 0)
                    <div class="p-4">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-medium text-gray-800">{{ $row['mois'] }}</span>
                            <span class="text-xs text-gray-500">{{ $row['nb_clotures'] }} clôture(s)</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 text-xs mt-2">
                            <div><span class="text-gray-500">Caisse</span><p class="font-medium text-gray-800">{{ number_format($row['caisse'], 0, ',', ' ') }} F</p></div>
                            <div><span class="text-gray-500">Dépenses</span><p class="font-medium text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</p></div>
                            <div><span class="text-gray-500">Net</span><p class="font-semibold {{ $row['net'] >= 0 ? 'text-green-700' : 'text-red-700' }}">{{ number_format($row['net'], 0, ',', ' ') }} F</p></div>
                        </div>
                    </div>
                @endif
            @endforeach
            @if(collect($tableauMensuel)->sum('nb_clotures') === 0)
                <p class="p-8 text-center text-gray-500 text-sm">Aucune clôture validée pour {{ $annee }}.</p>
            @endif
        </div>

        {{-- Desktop : tableau --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Mois</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Clôtures</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Caisse</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Dépenses</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Net</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($tableauMensuel as $row)
                        <tr class="{{ $row['nb_clotures'] === 0 ? 'text-gray-400' : 'hover:bg-gray-50' }}">
                            <td class="px-4 py-3 font-medium">{{ $row['mois'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $row['nb_clotures'] }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['caisse'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $row['net'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($row['net'], 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tableau annuel --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Détail annuel</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Année</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Caisse</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Dépenses</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Net</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tableauAnnuel as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $row['annee'] }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row['caisse'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ number_format($row['depenses'], 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $row['net'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                {{ number_format($row['net'], 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Aucune donnée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>