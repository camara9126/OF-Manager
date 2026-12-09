<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAchatRequest;
use App\Http\Requests\Admin\UpdateAchatRequest;
use App\Models\Achat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchatController extends Controller
{
    public function index(Request $request): View
    {
        $achats = Achat::query()
            ->with('createur')
            ->when($request->filled('recherche'), function ($q) use ($request) {
                $s = $request->input('recherche');
                $q->where(function ($q) use ($s) {
                    $q->where('libelle', 'like', "%{$s}%")
                      ->orWhere('fournisseur', 'like', "%{$s}%");
                });
            })
            ->when($request->filled('date_debut'), fn ($q) => $q->where('date_achat', '>=', $request->input('date_debut')))
            ->when($request->filled('date_fin'), fn ($q) => $q->where('date_achat', '<=', $request->input('date_fin')))
            ->orderByDesc('date_achat')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $totaux = [
            'ht' => $achats->sum('montant_ht'),
            'tva' => $achats->sum('montant_tva'),
            'ttc' => $achats->sum('montant_ttc'),
        ];

        return view('admin.achats.index', compact('achats', 'totaux'));
    }

    public function create(): View
    {
        return view('admin.achats.create');
    }

    public function store(StoreAchatRequest $request): RedirectResponse
    {

    
        $montants = Achat::calculerMontants(
            (float) $request->validated('montant_ttc'),
            (float) $request->validated('taux_tva')
        );

        Achat::create([
            ...$request->validated(),
            ...$montants,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.achats.index')
            ->with('success', 'Achat enregistré.');
    }

    public function edit(Achat $achat): View
    {
        return view('admin.achats.edit', compact('achat'));
    }

    public function update(UpdateAchatRequest $request, Achat $achat): RedirectResponse
    {
        $montants = Achat::calculerMontants(
            (float) $request->validated('montant_ht'),
            (float) $request->validated('taux_tva')
        );

        $achat->update([
            ...$request->validated(),
            ...$montants,
        ]);

        return redirect()
            ->route('admin.achats.index')
            ->with('success', 'Achat mis à jour.');
    }

    public function destroy(Achat $achat): RedirectResponse
    {
        $achat->delete();
        return redirect()
            ->route('admin.achats.index')
            ->with('success', 'Achat supprimé.');
    }
}