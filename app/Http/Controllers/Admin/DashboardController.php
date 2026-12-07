<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chariot;
use App\Models\ClotureJournaliere;
use App\Models\User;
use App\Models\Vente;
use App\Models\Achat;
use App\Models\Depenses;
use App\Models\Parametre;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $aujourdhui = now()->toDateString();

        $stats = [
            'chariots_actifs' => Chariot::where('actif', true)->count(),
            'gerants' => User::where('role', 'gerant')->count(),
            'clotures_en_attente' => ClotureJournaliere::where('statut', 'en_attente')->count(),
            'clotures_du_jour' => ClotureJournaliere::where('date_cloture', $aujourdhui)->count(),
        ];

        // Chariots actifs sans clôture aujourd'hui
        $chariotsSansCloture = Chariot::where('actif', true)
            ->whereDoesntHave('clotures', fn ($q) => $q->where('date_cloture', $aujourdhui))
            ->orderBy('nom')
            ->get();

        // 10 dernières clôtures en attente
        $dernieresEnAttente = ClotureJournaliere::where('statut', 'en_attente')
            ->with(['chariot', 'gerant'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

            // Comptabilité (totaux globaux)
            $tauxTva = Parametre::tauxTvaVente();
            $caTtc = Vente::where('statut', 'cloturee')->sum('total');
            $caTva = $caTtc - ($caTtc / (1 + $tauxTva / 100));

            $comptaStats = [
                'ca_global' => (float) $caTtc,
                'ca_mois' => (float) Vente::where('statut', 'cloturee')
                    ->whereYear('date_vente', now()->year)
                    ->whereMonth('date_vente', now()->month)
                    ->sum('total'),
                'tva_a_payer' => $caTva - (Achat::sum('montant_tva') + Depenses::whereNull('cloture_id')->sum('montant_tva')),
            ];
        return view('admin.dashboard', compact('stats', 'chariotsSansCloture', 'dernieresEnAttente', 'comptaStats', 'tauxTva'));
    }

    public function notifications(): View
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('admin.notifications', compact('notifications'));
    }

    public function marquerLue(string $id)
    {
        auth()->user()->unreadNotifications()->where('id', $id)->first()?->markAsRead();
        return back();
    }
}