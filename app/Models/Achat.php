<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achat extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_achat', 'fournisseur', 'libelle', 'categorie',
        'montant_ht', 'taux_tva', 'montant_tva', 'montant_ttc',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_achat' => 'date',
            'montant_ht' => 'decimal:2',
            'taux_tva' => 'decimal:2',
            'montant_tva' => 'decimal:2',
            'montant_ttc' => 'decimal:2',
        ];
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Calcul auto des montants TVA
    public static function calculerMontants(float $ttc, float $taux): array
    {
        $tva = round($ttc * $taux / 100, 2);
        return [
            'montant_tva' => $tva,
            'montant_ht' => round($ttc - $tva, 2),
        ];
    }
}
