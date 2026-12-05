<x-layout title="Mes produits">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Mes produits</h1>
        <p class="text-sm text-gray-500 mt-1">Chariot : {{ $chariot->nom }} — {{ $chariot->localisation }}</p>
    </div>

    {{-- Recherche --}}
    <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="recherche" value="{{ request('recherche') }}"
               placeholder="Rechercher un produit..."
               class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Rechercher</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        {{-- Mobile : cartes --}}
        <div class="md:hidden space-y-3">
            @forelse($produits as $produit)
                @php
                    $pivot = $produit->chariots->first()?->pivot;
                    $attache = $pivot !== null;
                    $prixEffectif = $pivot?->prix_override ?? $produit->prix;
                @endphp
                <div class="bg-white rounded-xl shadow p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $produit->nom }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Global : {{ number_format($produit->prix, 0, ',', ' ') }} F
                                @if($attache && $pivot->prix_override !== null)
                                    · <span class="text-orange-600 font-medium">Mon prix : {{ number_format($prixEffectif, 0, ',', ' ') }} F</span>
                                @endif
                            </p>
                        </div>
                        @if($attache)
                            @if($pivot->disponible)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 shrink-0">Dispo</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-600 shrink-0">Indispo</span>
                            @endif
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-400 shrink-0">Non attaché</span>
                        @endif
                    </div>
                    <div class="flex gap-2 mt-3">
                        <a href="{{ route('gerant.produits.edit', $produit) }}"
                        class="flex-1 text-center px-3 py-2.5 bg-orange-50 text-orange-700 text-sm font-medium rounded-lg">
                            {{ $attache ? 'Configurer' : 'Attacher' }}
                        </a>
                        @if($attache)
                            <form method="POST" action="{{ route('gerant.produits.detach', $produit) }}"
                                onsubmit="return confirm('Retirer ce produit ?');" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full px-3 py-2.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg">
                                    Retirer
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500 text-sm">
                    Aucun produit trouvé.
                </div>
            @endforelse
        </div>

        {{-- Desktop : tableau (ton tableau actuel) --}}
        <div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
            <!-- ton tableau actuel -->
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Produit</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Prix global</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Mon prix</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Disponible</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($produits as $produit)
                        @php
                            $pivot = $produit->chariots->first()?->pivot;
                            $attache = $pivot !== null;
                            $prixEffectif = $pivot?->prix_override ?? $produit->prix;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">{{ $produit->nom }}</div>
                                @if($produit->description)
                                    <div class="text-xs text-gray-500 truncate max-w-xs">{{ $produit->description }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ number_format($produit->prix, 0, ',', ' ') }} F</td>
                            <td class="px-4 py-3">
                                @if($attache)
                                    <span class="font-medium {{ $pivot->prix_override !== null ? 'text-orange-600' : 'text-gray-800' }}">
                                        {{ number_format($prixEffectif, 0, ',', ' ') }} F
                                    </span>
                                    @if($pivot->prix_override !== null)
                                        <span class="text-xs text-orange-500">(spécifique)</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($attache)
                                    @if($pivot->disponible)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Oui</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-600">Non</span>
                                    @endif
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-400">Non attaché</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('gerant.produits.edit', $produit) }}"
                                    class="text-orange-600 hover:text-orange-800 text-sm">
                                        {{ $attache ? 'Configurer' : 'Attacher' }}
                                    </a>
                                    @if($attache)
                                        <form method="POST" action="{{ route('gerant.produits.detach', $produit) }}"
                                            onsubmit="return confirm('Retirer ce produit de votre chariot ?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Retirer</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucun produit trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $produits->links() }}</div>
</x-layout>