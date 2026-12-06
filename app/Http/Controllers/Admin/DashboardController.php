<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chariot;
use App\Models\ClotureJournaliere;
use App\Models\User;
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
            $comptaStats = [
                'total_global' => ClotureJournaliere::where('statut', 'validee')->sum('montant_caisse'),
                'mois_courant' => ClotureJournaliere::where('statut', 'validee')
                    ->whereYear('date_cloture', now()->year)
                    ->whereMonth('date_cloture', now()->month)
                    ->sum('montant_caisse'),
                'annee_courante' => ClotureJournaliere::where('statut', 'validee')
                    ->whereYear('date_cloture', now()->year)
                    ->sum('montant_caisse'),
            ];
        return view('admin.dashboard', compact('stats', 'chariotsSansCloture', 'dernieresEnAttente', 'comptaStats'));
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