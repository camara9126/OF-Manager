<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepenseRequest;
use App\Http\Requests\Admin\UpdateDepenseRequest;
use App\Models\Depenses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepenseController extends Controller
{
    public function index(Request $request): View
    {
        $depenses = Depenses::query()
            ->whereNull('cloture_id') // uniquement les dépenses admin (hors clôture)
            ->when($request->filled('recherche'), fn ($q) => $q->where('libelle', 'like', '%' . $request->input('recherche') . '%'))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $totaux = [
            'montant' => $depenses->sum('montant'),
            'tva' => $depenses->sum('montant_tva'),
            'ttc' => $depenses->sum('montant_ttc'),
        ];

        return view('admin.depenses.index', compact('depenses', 'totaux'));
    }

    public function create(): View
    {
        return view('admin.depenses.create');
    }

    public function store(StoreDepenseRequest $request): RedirectResponse
    {
        $montant_ttc = (float) $request->validated('montant_ttc');
        $taux = (float) $request->validated('taux_tva');
        $tva = round($montant_ttc * $taux / 100, 2);

        Depenses::create([
            ...$request->validated(),
            'cloture_id' => null,
            'montant_tva' => $tva,
            'montant' => round($montant_ttc - $tva, 2),
        ]);

        return redirect()
            ->route('admin.depenses.index')
            ->with('success', 'Dépense enregistrée.');
    }

    public function edit(Depenses $depense): View
    {
        abort_unless($depense->cloture_id === null, 404);
        return view('admin.depenses.edit', compact('depense'));
    }

    public function update(UpdateDepenseRequest $request, Depense $depense): RedirectResponse
    {
        abort_unless($depense->cloture_id === null, 404);

        $montant = (float) $request->validated('montant');
        $taux = (float) $request->validated('taux_tva');
        $tva = round($montant * $taux / 100, 2);

        $depense->update([
            ...$request->validated(),
            'montant_tva' => $tva,
            'montant_ttc' => round($montant + $tva, 2),
        ]);

        return redirect()
            ->route('admin.depenses.index')
            ->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Depenses $depense): RedirectResponse
    {
        abort_unless($depense->cloture_id === null, 404);
        $depense->delete();
        return redirect()
            ->route('admin.depenses.index')
            ->with('success', 'Dépense supprimée.');
    }
}