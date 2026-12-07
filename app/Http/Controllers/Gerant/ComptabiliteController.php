<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\ClotureJournaliere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComptabiliteController extends Controller
{
   public function index(Request $request): View
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403);

        $annee = (int) $request->input('annee', now()->year);
        $tauxTva = Parametre::tauxTvaVente();

        $ventesQuery = Vente::where('chariot_id', $chariot->id)
            ->where('statut', 'cloturee');

        $caTtcGlobal = (clone $ventesQuery)->sum('total');
        $extraction = fn (float $ttc) => [
            'ht' => round($ttc / (1 + $tauxTva / 100), 2),
            'tva' => round($ttc - ($ttc / (1 + $tauxTva / 100)), 2),
            'ttc' => $ttc,
        ];
        $caGlobal = $extraction((float) $caTtcGlobal);

        // Mensuel
        $ventesMensuelles = (clone $ventesQuery)
            ->whereYear('date_vente', $annee)
            ->selectRaw('MONTH(date_vente) as mois, SUM(total) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois');

        // Dépenses de ses clôtures
        $depensesMensuelles = Depense::whereNotNull('cloture_id')
            ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id)->whereYear('date_cloture', $annee))
            ->selectRaw('MONTH(created_at) as mois, SUM(montant) as montant')
            ->groupBy('mois')
            ->pluck('montant', 'mois');

        $moisNoms = [
            'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
            'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
        ];
        $tableauMensuel = [];
        for ($m = 1; $m <= 12; $m++) {
            $caTtcM = (float) ($ventesMensuelles[$m] ?? 0);
            $caM = $extraction($caTtcM);
            $depM = (float) ($depensesMensuelles[$m] ?? 0);
            $tableauMensuel[] = [
                'mois' => $moisNoms[$m - 1],
                'ca_ht' => $caM['ht'],
                'ca_tva' => $caM['tva'],
                'ca_ttc' => $caM['ttc'],
                'depenses' => $depM,
                'benefice' => $caM['ht'] - $depM,
            ];
        }

        // Annuel
        $annees = (clone $ventesQuery)->selectRaw('YEAR(date_vente) as annee')->distinct()->orderByDesc('annee')->pluck('annee');
        $tableauAnnuel = [];
        foreach ($annees as $a) {
            $caTtcA = (float) (clone $ventesQuery)->whereYear('date_vente', $a)->sum('total');
            $caA = $extraction($caTtcA);
            $depA = (float) Depense::whereNotNull('cloture_id')
                ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id)->whereYear('date_cloture', $a))
                ->sum('montant');
            $tableauAnnuel[] = [
                'annee' => $a,
                'ca_ht' => $caA['ht'],
                'ca_tva' => $caA['tva'],
                'ca_ttc' => $caA['ttc'],
                'depenses' => $depA,
                'benefice' => $caA['ht'] - $depA,
            ];
        }

        return view('gerant.comptabilite.index', compact(
            'chariot', 'caGlobal', 'tableauMensuel', 'tableauAnnuel', 'annee', 'tauxTva'
        ));
    }
}