<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gerant\UpdateProduitChariotRequest;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitChariotController extends Controller
{
    public function index(Request $request): View
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403, 'Aucun chariot assigné.');

        // On charge tous les produits actifs + leurs infos pivot pour ce chariot
        $produits = Produit::query()
            ->where('actif', true)
            ->with(['chariots' => fn ($q) => $q->where('chariot_id', $chariot->id)])
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $query->where('nom', 'like', '%' . $request->input('recherche') . '%');
            })
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        return view('gerant.produits.index', compact('produits', 'chariot'));
    }

    public function edit(Produit $produit, Request $request): View
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403, 'Aucun chariot assigné.');

        $pivot = $chariot->produits()->where('produit_id', $produit->id)->first()?->pivot;

        return view('gerant.produits.edit', compact('produit', 'chariot', 'pivot'));
    }

    public function update(UpdateProduitChariotRequest $request, Produit $produit): RedirectResponse
    {
        $chariot = $request->user()->chariot;

        // attach() est idempotent grâce à la contrainte unique : on utilise syncWithoutDetaching
        $chariot->produits()->syncWithoutDetaching([
            $produit->id => [
                'prix_override' => $request->validated('prix_override'),
                'disponible' => $request->validated('disponible'),
            ],
        ]);

        return redirect()
            ->route('gerant.produits.index')
            ->with('success', "Le produit « {$produit->nom} » a été mis à jour pour votre chariot.");
    }

    public function detach(Produit $produit, Request $request): RedirectResponse
    {
        $chariot = $request->user()->chariot;

        $chariot->produits()->detach($produit->id);

        return redirect()
            ->route('gerant.produits.index')
            ->with('success', "Le produit « {$produit->nom} » a été retiré de votre chariot.");
    }
}