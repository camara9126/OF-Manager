<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejeterClotureRequest;
use App\Models\Chariot;
use App\Models\Clotures_Journalieres;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClotureController extends Controller
{
    public function index(Request $request): View
    {
        $clotures = Clotures_Journalieres::query()
            ->with(['chariot', 'gerant'])
            ->withCount('depenses')
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('statut', $request->input('statut'));
            })
            ->when($request->filled('chariot_id'), function ($query) use ($request) {
                $query->where('chariot_id', $request->input('chariot_id'));
            })
            ->when($request->filled('date_debut'), function ($query) use ($request) {
                $query->where('date_cloture', '>=', $request->input('date_debut'));
            })
            ->when($request->filled('date_fin'), function ($query) use ($request) {
                $query->where('date_cloture', '<=', $request->input('date_fin'));
            })
            ->orderByDesc('date_cloture')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $chariots = Chariot::orderBy('nom')->get();

        return view('admin.clotures.index', compact('clotures', 'chariots'));
    }

    public function show(Clotures_Journalieres $cloture): View
    {
        $cloture->load(['chariot', 'gerant', 'validateur', 'depenses']);

        return view('admin.clotures.show', compact('cloture'));
    }

    public function valider(Clotures_Journalieres $cloture): RedirectResponse
    {
        if (! $cloture->estEnAttente()) {
            return back()->with('error', 'Cette clôture a déjà été traitée.');
        }

        $cloture->update([
            'statut' => 'validee',
            'valide_par' => auth()->id(),
            'valide_le' => now(),
            'motif_rejet' => null,
        ]);

        return redirect()
            ->route('admin.clotures.show', $cloture)
            ->with('success', 'Clôture validée.');
    }

    public function rejeter(RejeterClotureRequest $request, Clotures_Journalieres $cloture): RedirectResponse
    {
        if (! $cloture->estEnAttente()) {
            return back()->with('error', 'Cette clôture a déjà été traitée.');
        }

        $cloture->update([
            'statut' => 'rejetee',
            'valide_par' => auth()->id(),
            'valide_le' => now(),
            'motif_rejet' => $request->validated('motif_rejet'),
        ]);

        return redirect()
            ->route('admin.clotures.show', $cloture)
            ->with('success', 'Clôture rejetée. Le gérant pourra la corriger.');
    }
}