<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Depenses extends Model
{
    protected $table = 'depenses';

    protected $fillable = [
        'cloture_id', 'libelle', 'categorie', 'montant',
        'taux_tva', 'montant_tva', 'montant_ttc',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'taux_tva' => 'decimal:2',
            'montant_tva' => 'decimal:2',
            'montant_ttc' => 'decimal:2',
        ];
    }

    public function cloture(): BelongsTo
    {
        return $this->belongsTo(ClotureJournaliere::class, 'cloture_id');
    }
}
