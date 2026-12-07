<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'chariot_id', 'user_id', 'date_vente', 'total',
        'statut', 'annulee_le', 'motif_annulation',
    ];

    protected function casts(): array
    {
        return [
            'date_vente' => 'date',
            'total' => 'decimal:2',
            'annulee_le' => 'datetime',
        ];
    }

    public function chariot(): BelongsTo
    {
        return $this->belongsTo(Chariot::class);
    }

    public function gerant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(VenteLigne::class);
    }

    public function estActive(): bool
    {
        return $this->statut === 'active';
    }

    public function estAnnulee(): bool
    {
        return $this->statut === 'annulee';
    }

    public function estCloturee(): bool
    {
        return $this->statut === 'cloturee';
    }
}
