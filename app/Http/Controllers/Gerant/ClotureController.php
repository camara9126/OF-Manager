<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gerant\StoreClotureRequest;
use App\Http\Requests\Gerant\UpdateClotureRequest;
use App\Models\Clotures_Journalieres;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClotureController extends Controller
{
    public function index(Request $request): View
    {
        $chariotId = $request->user()->chariot_id;

        $clotures = Clotures_Journalieres::query()
            ->where('chariot_id', $chariotId)
            ->withCount('depenses')
            ->when($request->filled('statut'), function ($query) use ($request) {
                $query->where('statut', $request->input('statut'));
            })
            ->when($request->filled('date_debut'), function ($query) use ($request) {
                $query->where('date_cloture', '>=', $request->input('date_debut'));
            })
            ->when($request->filled('date_fin'), function ($query) use ($request) {
                $query->where('date_cloture', '<=', $request->input('date_fin'));
            })
            ->orderByDesc('date_cloture')
            ->paginate(15)
            ->withQueryString();

        return view('gerant.clotures.index', compact('clotures'));
    }

    public function create(): View
    {
        return view('gerant.clotures.create');
    }

    public function store(StoreClotureRequest $request): RedirectResponse
    {
        $cloture = DB::transaction(function () use ($request) {
            $cloture = Clotures_Journalieres::create([
                'chariot_id' => $request->user()->chariot_id,
                'user_id' => $request->user()->id,
                'date_cloture' => $request->validated('date_cloture'),
                'montant_caisse' => $request->validated('montant_caisse'),
                'commentaire' => $request->validated('commentaire'),
                'statut' => 'en_attente',
            ]);

            $this->syncDepenses($cloture, $request->validated('depenses') ?? []);

            return $cloture;
        });

        return redirect()
            ->route('gerant.clotures.show', $cloture)
            ->with('success', 'Clôture enregistrée. Elle est en attente de validation.');
    }

    public function show(Clotures_Journalieres $cloture): View
    {
        $this->authorizeCloture($cloture);

        $cloture->load(['depenses', 'gerant', 'validateur']);

        return view('gerant.clotures.show', compact('cloture'));
    }

    public function edit(Clotures_Journalieres $cloture): View
    {
        $this->authorizeCloture($cloture);

        abort_unless(in_array($cloture->statut, ['en_attente', 'rejetee'], true), 403,
            'Cette clôture ne peut plus être modifiée.');

        $cloture->load('depenses');

        return view('gerant.clotures.edit', compact('cloture'));
    }

    public function update(UpdateClotureRequest $request, Clotures_Journalieres $cloture): RedirectResponse
    {
        DB::transaction(function () use ($request, $cloture) {
            $cloture->update([
                'date_cloture' => $request->validated('date_cloture'),
                'montant_caisse' => $request->validated('montant_caisse'),
                'commentaire' => $request->validated('commentaire'),
                // Réouverture : on repasse en_attente si c'était rejetée
                'statut' => 'en_attente',
                'motif_rejet' => null,
                'valide_par' => null,
                'valide_le' => null,
            ]);

            // On remplace toutes les dépenses
            $cloture->depenses()->delete();
            $this->syncDepenses($cloture, $request->validated('depenses') ?? []);
        });

        return redirect()
            ->route('gerant.clotures.show', $cloture)
            ->with('success', 'Clôture mise à jour. Elle repasse en attente de validation.');
    }

    // ---- Helpers ----

    private function authorizeCloture(Clotures_Journalieres $cloture): void
    {
        abort_unless(
            $cloture->chariot_id === auth()->user()->chariot_id,
            403,
            'Vous ne pouvez accéder qu\'aux clôtures de votre chariot.'
        );
    }

    private function syncDepenses(Clotures_Journalieres $cloture, array $depenses): void
    {
        foreach ($depenses as $d) {
            if (empty($d['libelle']) && empty($d['montant'])) {
                continue;
            }
            $cloture->depenses()->create([
                'libelle' => $d['libelle'],
                'montant' => $d['montant'],
            ]);
        }
    }
}