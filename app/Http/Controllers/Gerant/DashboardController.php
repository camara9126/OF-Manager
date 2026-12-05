<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $chariot = auth()->user()->chariot;
        abort_unless($chariot, 403, 'Aucun chariot assigné.');

        $aujourdhui = now()->toDateString();

        $clotureAujourdhui = $chariot->clotures()
            ->where('date_cloture', $aujourdhui)
            ->first();

        $dernieresClotures = $chariot->clotures()
            ->orderByDesc('date_cloture')
            ->limit(5)
            ->get();

        $stats = [
            'en_attente' => $chariot->clotures()->where('statut', 'en_attente')->count(),
            'validees' => $chariot->clotures()->where('statut', 'validee')->count(),
            'rejetees' => $chariot->clotures()->where('statut', 'rejetee')->count(),
        ];

        return view('gerant.dashboard', compact('chariot', 'clotureAujourdhui', 'dernieresClotures', 'stats'));
    }
}