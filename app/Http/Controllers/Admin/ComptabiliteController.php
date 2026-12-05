<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chariot;
use App\Models\Clotures_journalieres;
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

        // Requête de base : clôtures validées, filtrées par chariot si besoin
        $baseQuery = Clotures_journalieres::where('statut', 'validee')
            ->when($chariotId, fn ($q) => $q->where('chariot_id', $chariotId));

        // ---- Cartes résumé ----
        $totalGlobal = (clone $baseQuery)->sum('montant_caisse');

        $totalMois = (clone $baseQuery)
            ->whereYear('date_cloture', $anneeCourante)
            ->whereMonth('date_cloture', $moisCourant)
            ->sum('montant_caisse');

        $totalAnnee = (clone $baseQuery)
            ->whereYear('date_cloture', $anneeCourante)
            ->sum('montant_caisse');

        // ---- Détail mensuel de l'année sélectionnée ----
        $mensuel = (clone $baseQuery)
            ->whereYear('date_cloture', $annee)
            ->selectRaw('MONTH(date_cloture) as mois, COUNT(*) as nb_clotures, SUM(montant_caisse) as total_caisse')
            ->groupBy('mois')
            ->orderBy('mois')
            ->get()
            ->keyBy('mois');

        // Dépenses par mois (via la table depenses liée aux clôtures)
        $depensesParMois = DB::table('depenses')
            ->join('clotures_journalieres', 'depenses.cloture_id', '=', 'clotures_journalieres.id')
            ->where('clotures_journalieres.statut', 'validee')
            ->when($chariotId, fn ($q) => $q->where('clotures_journalieres.chariot_id', $chariotId))
            ->whereYear('clotures_journalieres.date_cloture', $annee)
            ->selectRaw('MONTH(clotures_journalieres.date_cloture) as mois, SUM(depenses.montant) as total_depenses')
            ->groupBy('mois')
            ->pluck('total_depenses', 'mois');

        // Construction du tableau mensuel (12 mois)
        $moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
        $tableauMensuel = [];
        for ($m = 1; $m <= 12; $m++) {
            $caisse = (float) ($mensuel[$m]->total_caisse ?? 0);
            $depenses = (float) ($depensesParMois[$m] ?? 0);
            $tableauMensuel[] = [
                'mois' => $moisNoms[$m - 1],
                'nb_clotures' => $mensuel[$m]->nb_clotures ?? 0,
                'caisse' => $caisse,
                'depenses' => $depenses,
                'net' => $caisse - $depenses,
            ];
        }

        // ---- Détail annuel (toutes années disponibles) ----
        $anneesDispos = (clone $baseQuery)
            ->selectRaw('YEAR(date_cloture) as annee')
            ->distinct()
            ->orderByDesc('annee')
            ->pluck('annee');

        $tableauAnnuel = [];
        foreach ($anneesDispos as $a) {
            $caisse = (float) (clone $baseQuery)->whereYear('date_cloture', $a)->sum('montant_caisse');
            $depenses = (float) DB::table('depenses')
                ->join('clotures_journalieres', 'depenses.cloture_id', '=', 'clotures_journalieres.id')
                ->where('clotures_journalieres.statut', 'validee')
                ->when($chariotId, fn ($q) => $q->where('clotures_journalieres.chariot_id', $chariotId))
                ->whereYear('clotures_journalieres.date_cloture', $a)
                ->sum('depenses.montant');

            $tableauAnnuel[] = [
                'annee' => $a,
                'caisse' => $caisse,
                'depenses' => $depenses,
                'net' => $caisse - $depenses,
            ];
        }

        $chariots = Chariot::orderBy('nom')->get();

        return view('admin.comptabilite.index', compact(
            'totalGlobal', 'totalMois', 'totalAnnee',
            'tableauMensuel', 'tableauAnnuel',
            'chariots', 'chariotId', 'annee', 'anneeCourante'
        ));
    }
}