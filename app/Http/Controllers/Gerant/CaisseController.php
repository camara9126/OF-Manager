<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\VenteLigne;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CaisseController extends Controller
{
    public function index(Request $request): View
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403, 'Aucun chariot assigné.');

        $date = $request->input('date', now()->toDateString());

        // Ventes du jour
        $ventes = Vente::where('chariot_id', $chariot->id)
            ->where('date_vente', $date)
            ->with(['lignes', 'gerant'])
            ->orderByDesc('created_at')
            ->get();

        $totalVentes = $ventes->where('statut', 'active')->sum('total');
        $nbVentesActives = $ventes->where('statut', 'active')->count();

        // Vérifier si la clôture du jour existe déjà
        $clotureExistante = \App\Models\ClotureJournaliere::where('chariot_id', $chariot->id)
            ->where('date_cloture', $date)
            ->first();

        // Produits disponibles pour ce chariot (actifs et dispo)
        $produits = $chariot->produits()
            ->wherePivot('disponible', true)
            ->where('produits.actif', true)
            ->orderBy('produits.nom')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nom' => $p->nom,
                'prix' => (float) ($p->pivot->prix_override ?? $p->prix),
            ]);

        return view('gerant.caisse.index', compact(
            'chariot', 'ventes', 'date', 'totalVentes', 'nbVentesActives',
            'clotureExistante', 'produits'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403);

        $date = $request->input('date_vente', now()->toDateString());

        // Vérifier que la clôture n'existe pas
        $clotureExiste = \App\Models\ClotureJournaliere::where('chariot_id', $chariot->id)
            ->where('date_cloture', $date)
            ->exists();
        abort_if($clotureExiste, 403, 'La clôture du jour est déjà déclarée.');

        $validated = $request->validate([
            'date_vente' => ['required', 'date', 'before_or_equal:today'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', 'exists:produits,id'],
            'lignes.*.quantite' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'lignes.required' => 'Ajoutez au moins un produit au ticket.',
            'lignes.*.produit_id.required' => 'Produit obligatoire.',
            'lignes.*.quantite.required' => 'Quantité obligatoire.',
            'lignes.*.quantite.min' => 'Quantité ≥ 1.',
        ]);

        DB::transaction(function () use ($validated, $chariot, $request) {
            $vente = Vente::create([
                'chariot_id' => $chariot->id,
                'user_id' => $request->user()->id,
                'date_vente' => $validated['date_vente'],
                'total' => 0,
                'statut' => 'active',
            ]);

            $total = 0;
            foreach ($validated['lignes'] as $ligne) {
                $produit = Produit::findOrFail($ligne['produit_id']);

                // Vérifier que le produit est bien disponible pour ce chariot
                $pivot = $chariot->produits()->where('produit_id', $produit->id)->first();
                $prix = $pivot && $pivot->pivot->prix_override !== null
                    ? (float) $pivot->pivot->prix_override
                    : (float) $produit->prix;

                $sousTotal = $prix * $ligne['quantite'];
                $total += $sousTotal;

                // Calcule des Taux et Montant TVA
                $taux = (float) 18;
                $tva = round($sousTotal * $taux / 100, 2);
                $montant_ht = (float) $sousTotal - $tva ;
                

                VenteLigne::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $produit->id,
                    'produit_nom' => $produit->nom,
                    'prix_unitaire' => $prix,
                    'quantite' => $ligne['quantite'],
                    'sous_total' => $sousTotal,
                    'taux_tva' => $taux,
                    'montant_tva' => $tva,
                    'montant_ht' => $montant_ht
                ]);
            }

            $vente->update(['total' => $total]);
        });

        return redirect()
            ->route('gerant.caisse.index', ['date' => $date])
            ->with('success', 'Vente enregistrée.');
    }

    public function annuler(Request $request, Vente $vente): RedirectResponse
    {
        $chariot = $request->user()->chariot;
        abort_unless($vente->chariot_id === $chariot->id, 403);
        abort_unless($vente->estActive(), 403, 'Seules les ventes actives peuvent être annulées.');

        // Vérifier que la clôture n'existe pas déjà
        $clotureExiste = \App\Models\ClotureJournaliere::where('chariot_id', $chariot->id)
            ->where('date_cloture', $vente->date_vente)
            ->exists();
        abort_if($clotureExiste, 403, 'La clôture du jour est déjà déclarée.');

        $validated = $request->validate([
            'motif_annulation' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $vente->update([
            'statut' => 'annulee',
            'annulee_le' => now(),
            'motif_annulation' => $validated['motif_annulation'],
        ]);

        return redirect()
            ->route('gerant.caisse.index', ['date' => $vente->date_vente->toDateString()])
            ->with('success', 'Vente annulée.');
    }

    public function destroy(Request $request, Vente $vente): RedirectResponse
    {
        $chariot = $request->user()->chariot;
        abort_unless($vente->chariot_id === $chariot->id, 403);
        abort_unless($vente->estActive(), 403);

        $clotureExiste = \App\Models\ClotureJournaliere::where('chariot_id', $chariot->id)
            ->where('date_cloture', $vente->date_vente)
            ->exists();
        abort_if($clotureExiste, 403);

        $date = $vente->date_vente->toDateString();
        $vente->delete();

        return redirect()
            ->route('gerant.caisse.index', ['date' => $date])
            ->with('success', 'Vente supprimée.');
    }
}