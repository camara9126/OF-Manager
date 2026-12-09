<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Depenses;
use App\Models\Parametre;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComptabiliteController extends Controller
{
    public function index(Request $request): View
    {
        $chariot = $request->user()->chariot;
        abort_unless($chariot, 403, 'Aucun chariot assigné.');

        $annee = (int) $request->input('annee', now()->year);
        $anneeCourante = now()->year;
        $moisCourant = now()->month;
        $tauxTva = Parametre::tauxTvaVente();

        // Fonction d'extraction TVA (version classique, cohérence d'arrondi)
        $extraction = function (float $ttc) use ($tauxTva): array {
            $ht = round($ttc / (1 + $tauxTva / 100), 2);
            return [
                'ht'  => $ht,
                'tva' => round($ttc - $ht, 2),
                'ttc' => $ttc,
            ];
        };

        // ---- Ventes clôturées de son chariot ----
        $ventesQuery = Vente::where('chariot_id', $chariot->id)
            ->where('statut', 'cloturee');

        $caTtcGlobal = (float) (clone $ventesQuery)->sum('total');
        $caTtcMois = (float) (clone $ventesQuery)
            ->whereYear('date_vente', $anneeCourante)
            ->whereMonth('date_vente', $moisCourant)
            ->sum('total');
        $caTtcAnnee = (float) (clone $ventesQuery)
            ->whereYear('date_vente', $annee)
            ->sum('total');

        $caGlobal = $extraction($caTtcGlobal);
        $caMois = $extraction($caTtcMois);
        $caAnnee = $extraction($caTtcAnnee);

        // ---- Dépenses de ses clôtures ----
        $depensesQuery = Depenses::whereNotNull('cloture_id')
            ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id));

        $depensesGlobal = (float) (clone $depensesQuery)->sum('montant');
        $depensesAnnee = (float) (clone $depensesQuery)
            ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id)->whereYear('date_cloture', $annee))
            ->sum('montant');

        $beneficeGlobal = $caGlobal['ht'] - $depensesGlobal;
        $beneficeAnnee = $caAnnee['ht'] - $depensesAnnee;

        // ---- Détail mensuel ----
        $moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

        $ventesMensuelles = (clone $ventesQuery)
            ->whereYear('date_vente', $annee)
            ->selectRaw('MONTH(date_vente) as mois, SUM(total) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois');

        $depensesMensuelles = Depenses::whereNotNull('cloture_id')
            ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id)->whereYear('date_cloture', $annee))
            ->selectRaw('MONTH(created_at) as mois, SUM(montant) as montant')
            ->groupBy('mois')
            ->pluck('montant', 'mois');

        $tableauMensuel = [];
        for ($m = 1; $m <= 12; $m++) {
            $caTtcM = (float) ($ventesMensuelles[$m] ?? 0);
            $caM = $extraction($caTtcM);
            $depM = (float) ($depensesMensuelles[$m] ?? 0);

            $tableauMensuel[] = [
                'mois'       => $moisNoms[$m - 1],
                'ca_ht'      => $caM['ht'],
                'ca_tva'     => $caM['tva'],
                'ca_ttc'     => $caM['ttc'],
                'depenses'   => $depM,
                'benefice'   => $caM['ht'] - $depM,
                'a_activite' => ($caTtcM > 0 || $depM > 0),
            ];
        }

        // ---- Détail annuel ----
        $annees = (clone $ventesQuery)
            ->selectRaw('YEAR(date_vente) as annee')
            ->distinct()
            ->orderByDesc('annee')
            ->pluck('annee');

        $tableauAnnuel = [];
        foreach ($annees as $a) {
            $caTtcA = (float) (clone $ventesQuery)->whereYear('date_vente', $a)->sum('total');
            $caA = $extraction($caTtcA);

            $depA = (float) Depenses::whereNotNull('cloture_id')
                ->whereHas('cloture', fn ($q) => $q->where('chariot_id', $chariot->id)->whereYear('date_cloture', $a))
                ->sum('montant');

            $tableauAnnuel[] = [
                'annee'    => $a,
                'ca_ht'    => $caA['ht'],
                'ca_tva'   => $caA['tva'],
                'ca_ttc'   => $caA['ttc'],
                'depenses' => $depA,
                'benefice' => $caA['ht'] - $depA,
            ];
        }

        return view('gerant.comptabilite.index', compact(
            'chariot',
            'caGlobal', 'caMois', 'caAnnee',
            'depensesGlobal', 'depensesAnnee',
            'beneficeGlobal', 'beneficeAnnee',
            'tableauMensuel', 'tableauAnnuel',
            'annee', 'anneeCourante', 'tauxTva'
        ));
    }
}