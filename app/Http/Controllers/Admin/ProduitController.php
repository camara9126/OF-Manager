<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProduitRequest;
use App\Http\Requests\Admin\UpdateProduitRequest;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $produits = Produit::query()
            ->withCount('chariots')
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $search = $request->input('recherche');
                $query->where('nom', 'like', "%{$search}%");
            })
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('actif', $request->input('statut') === 'actif');
            })
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('admin.produits.index', compact('produits'));
    }

    public function create(): View
    {
        return view('admin.produits.create');
    }

    public function store(StoreProduitRequest $request): RedirectResponse
    {
        $produit = Produit::create($request->validated());

        return redirect()
            ->route('admin.produits.index')
            ->with('success', "Le produit « {$produit->nom} » a été créé.");
    }

    public function edit(Produit $produit): View
    {
        return view('admin.produits.edit', compact('produit'));
    }

    public function update(UpdateProduitRequest $request, Produit $produit): RedirectResponse
    {
        $produit->update($request->validated());

        return redirect()
            ->route('admin.produits.index')
            ->with('success', "Le produit « {$produit->nom} » a été mis à jour.");
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        if ($produit->chariots()->exists()) {
            return redirect()
                ->route('admin.produits.index')
                ->with('error', "Impossible de supprimer « {$produit->nom} » : il est rattaché à des chariots. Désactivez-le plutôt.");
        }

        $nom = $produit->nom;
        $produit->delete();

        return redirect()
            ->route('admin.produits.index')
            ->with('success', "Le produit « {$nom} » a été supprimé.");
    }
}