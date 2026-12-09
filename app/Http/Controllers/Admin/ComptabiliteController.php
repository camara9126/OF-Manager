<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\Chariot;
use App\Models\ClotureJournaliere;
use App\Models\Depenses;
use App\Models\Parametre;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComptabiliteController extends Controller
{
    public function index(Request $request): View
    {
        $chariotId = $request->input('chariot_id');
        $annee = (int) $request->input('annee', now()->year);
        $anneeCourante = now()->year;
        $moisCourant = now()->month;
        $tauxTva = Parametre::tauxTvaVente();

        // ============ VENTES (CA) ============
        $ventesQuery = Vente::query()
            ->where('statut', 'cloturee')
            ->when($chariotId, fn ($q) => $q->where('chariot_id', $chariotId));

        $caTtcGlobal = (clone $ventesQuery)->sum('total');
        $caTtcMois = (clone $ventesQuery)
            ->whereYear('date_vente', $anneeCourante)
            ->whereMonth('date_vente', $moisCourant)
            ->sum('total');
        $caTtcAnnee = (clone $ventesQuery)
            ->whereYear('date_vente', $anneeCourante)
            ->sum('total');

        // Extraction TVA depuis TTC
        $extraction = fn (float $ttc) => [
            'ht' => round($ttc / (1 + $tauxTva / 100), 2),
            'tva' => round($ttc - ($ttc / (1 + $tauxTva / 100)), 2),
            'ttc' => $ttc,
        ];

        $caGlobal = $extraction((float) $caTtcGlobal);
        $caMois = $extraction((float) $caTtcMois);
        $caAnnee = $extraction((float) $caTtcAnnee);

        // ============ ACHATS ============
        $achatsQuery = Achat::query();
        $achatsGlobal = [
            'ht' => (float) (clone $achatsQuery)->sum('montant_ht'),
            'tva' => (float) (clone $achatsQuery)->sum('montant_tva'),
            'ttc' => (float) (clone $achatsQuery)->sum('montant_ttc'),
        ];
        $achatsAnnee = [
            'ht' => (float) (clone $achatsQuery)->whereYear('date_achat', $annee)->sum('montant_ht'),
            'tva' => (float) (clone $achatsQuery)->whereYear('date_achat', $annee)->sum('montant_tva'),
            'ttc' => (float) (clone $achatsQuery)->whereYear('date_achat', $annee)->sum('montant_ttc'),
        ];

        // ============ DÉPENSES ADMIN ============
        $depensesQuery = Depenses::query()->whereNull('cloture_id');
        $depensesGlobal = [
            'montant' => (float) (clone $depensesQuery)->sum('montant'),
            'tva' => (float) (clone $depensesQuery)->sum('montant_tva'),
            'ttc' => (float) (clone $depensesQuery)->sum('montant_ttc'),
        ];
        $depensesAnnee = [
            'montant' => (float) (clone $depensesQuery)->whereYear('created_at', $annee)->sum('montant'),
            'tva' => (float) (clone $depensesQuery)->whereYear('created_at', $annee)->sum('montant_tva'),
            'ttc' => (float) (clone $depensesQuery)->whereYear('created_at', $annee)->sum('montant_ttc'),
        ];

        // ============ DÉPENSES GÉRANTS (liées aux clôtures) ============
        $depensesGerantsQuery = Depenses::query()->whereNotNull('cloture_id');
        $depensesGerantsGlobal = (float) (clone $depensesGerantsQuery)->sum('montant_ttc');
        $depensesGerantsAnnee = (float) (clone $depensesGerantsQuery)
            ->whereHas('cloture', fn ($q) => $q->whereYear('date_cloture', $annee))
            ->sum('montant_ttc');

        // ============ SYNTHÈSE GLOBALE ============
        $tvaCollectee = $caGlobal['tva'];
        $tvaRecuperable = $achatsGlobal['tva'] + $depensesGlobal['tva'];
        $tvaAPayer = $tvaCollectee - $tvaRecuperable;

        $beneficeNetGlobal = $caGlobal['ttc'] - $achatsGlobal['ttc'] - $depensesGlobal['ttc'] - $depensesGerantsGlobal;

        // ============ SYNTHÈSE ANNUELLE ============
        $tvaCollecteeAnnee = $caAnnee['tva'];
        $tvaRecuperableAnnee = $achatsAnnee['tva'] + $depensesAnnee['tva'];
        $tvaAPayerAnnee = $tvaCollecteeAnnee - $tvaRecuperableAnnee;
        $beneficeNetAnnee = $caAnnee['ttc'] - $achatsAnnee['ttc'] - $depensesAnnee['ttc'] - $depensesGerantsAnnee;

        // ============ DÉTAIL MENSUEL ============
        $moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

        $ventesMensuelles = (clone $ventesQuery)
            ->whereYear('date_vente', $annee)
            ->selectRaw('MONTH(date_vente) as mois, SUM(total) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois');

        $achatsMensuels = Achat::whereYear('date_achat', $annee)
            ->selectRaw('MONTH(date_achat) as mois, SUM(montant_ht) as ht, SUM(montant_tva) as tva, SUM(montant_ttc) as ttc')
            ->groupBy('mois')
            ->get()
            ->keyBy('mois');

        $depensesMensuelles = Depenses::whereNull('cloture_id')
            ->whereYear('created_at', $annee)
            ->selectRaw('MONTH(created_at) as mois, SUM(montant_ttc) as montant, SUM(montant_tva) as tva')
            ->groupBy('mois')
            ->get()
            ->keyBy('mois');

        $tableauMensuel = [];
        for ($m = 1; $m <= 12; $m++) {
            $caTtcM = (float) ($ventesMensuelles[$m] ?? 0);
            $caM = $extraction($caTtcM);

            $achatM = $achatsMensuels[$m] ?? null;
            $depM = $depensesMensuelles[$m] ?? null;

            $achatHt = (float) ($achatM->ht ?? 0);
            $achatTtc = (float) ($achatM->ttc ?? 0);
            $achatTva = (float) ($achatM->tva ?? 0);
            $depMontant = (float) ($depM->montant ?? 0);
            $depTva = (float) ($depM->tva ?? 0);

            $tvaCollecteeM = $caM['tva'];
            $tvaRecupM = $achatTva + $depTva;
            $tvaAPayerM = $tvaCollecteeM - $tvaRecupM;
            $beneficeM = $caM['ttc'] - $achatTtc - $depMontant;

            $tableauMensuel[] = [
                'mois' => $moisNoms[$m - 1],
                'ca_ht' => $caM['ht'],
                'ca_tva' => $caM['tva'],
                'ca_ttc' => $caM['ttc'],
                'achats_ht' => $achatHt,
                'achats_ttc' => $achatTtc,
                'achats_tva' => $achatTva,
                'depenses' => $depMontant,
                'depenses_tva' => $depTva,
                'tva_a_payer' => $tvaAPayerM,
                'benefice' => $beneficeM,
            ];
        }

        // ============ DÉTAIL ANNUEL ============
        $anneesVentes = (clone $ventesQuery)->selectRaw('YEAR(date_vente) as annee')->distinct()->pluck('annee');
        $anneesAchats = Achat::selectRaw('YEAR(date_achat) as annee')->distinct()->pluck('annee');
        $annees = $anneesVentes->merge($anneesAchats)->unique()->sortDesc()->values();

        $tableauAnnuel = [];
        foreach ($annees as $a) {
            $caTtcA = (float) (clone $ventesQuery)->whereYear('date_vente', $a)->sum('total');
            $caA = $extraction($caTtcA);

            $achatHtA = (float) Achat::whereYear('date_achat', $a)->sum('montant_ht');
            $achatTtcA = (float) Achat::whereYear('date_achat', $a)->sum('montant_ttc');
            $achatTvaA = (float) Achat::whereYear('date_achat', $a)->sum('montant_tva');
            $depMontantA = (float) Depenses::whereNull('cloture_id')->whereYear('created_at', $a)->sum('montant');
            $depTvaA = (float) Depenses::whereNull('cloture_id')->whereYear('created_at', $a)->sum('montant_tva');

            $tvaAPayerA = $caA['tva'] - ($achatTvaA + $depTvaA);
            $beneficeA = $caA['ttc'] - $achatTtcA - $depMontantA;

            $tableauAnnuel[] = [
                'annee' => $a,
                'ca_ht' => $caA['ht'],
                'ca_tva' => $caA['tva'],
                'ca_ttc' => $caA['ttc'],
                'achats_ht' => $achatHtA,
                'achats_ttc' => $achatTtcA,
                'depenses_ttc' => $depMontantA,
                'tva_a_payer' => $tvaAPayerA,
                'benefice' => $beneficeA,
            ];
        }

        $chariots = Chariot::orderBy('nom')->get();

        return view('admin.comptabilite.index', compact(
            'caGlobal', 'caMois', 'caAnnee',
            'achatsGlobal', 'achatsAnnee',
            'depensesGlobal', 'depensesAnnee', 'depensesGerantsGlobal', 'depensesGerantsAnnee',
            'tvaCollectee', 'tvaRecuperable', 'tvaAPayer',
            'tvaCollecteeAnnee', 'tvaRecuperableAnnee', 'tvaAPayerAnnee',
            'beneficeNetGlobal', 'beneficeNetAnnee',
            'tableauMensuel', 'tableauAnnuel',
            'chariots', 'chariotId', 'annee', 'anneeCourante', 'tauxTva'
        ));
    }
}