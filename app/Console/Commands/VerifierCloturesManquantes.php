<?php

namespace App\Console\Commands;

use App\Models\Chariot;
use App\Models\User;
use App\Notifications\ClotureManquante;
use Illuminate\Console\Command;

class VerifierCloturesManquantes extends Command
{
    protected $signature = 'clotures:verifier {date?}';
    protected $description = 'Vérifie les chariots actifs sans clôture pour une date et notifie les admins';

    public function handle(): int
    {
        $date = $this->argument('date') ?? now()->toDateString();

        $chariotsSansCloture = Chariot::where('actif', true)
            ->whereDoesntHave('clotures', fn ($q) => $q->where('date_cloture', $date))
            ->get();

        if ($chariotsSansCloture->isEmpty()) {
            $this->info("Aucune clôture manquante pour le {$date}.");
            return self::SUCCESS;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($chariotsSansCloture as $chariot) {
            foreach ($admins as $admin) {
                $admin->notify(new ClotureManquante($chariot, $date));
            }
        }

        $this->info("{$chariotsSansCloture->count()} chariot(s) sans clôture pour le {$date}. Admins notifiés.");

        return self::SUCCESS;
    }
}