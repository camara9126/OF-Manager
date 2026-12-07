<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClotureJournaliere extends Model
{
    protected $table = 'clotures_journalieres';

    protected $fillable = [
        'chariot_id',
        'user_id',
        'date_cloture',
        'montant_caisse',
        'commentaire',
        'statut',
        'valide_par',
        'valide_le',
        'motif_rejet',
        'total_ventes',
        'montant_compte',
        'ecart',
        'nb_ventes',
    ];

    protected function casts(): array
    {
        return [
            'date_cloture' => 'date',
            'montant_caisse' => 'decimal:2',
            'valide_le' => 'datetime',
            'total_ventes' => 'decimal:2',
            'montant_compte' => 'decimal:2',
            'ecart' => 'decimal:2',
            'nb_ventes' => 'integer',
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

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function depenses(): HasMany
    {
        return $this->hasMany(Depenses::class, 'cloture_id');
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class, 'chariot_id', 'chariot_id')
            ->where('date_vente', $this->date_cloture);
    }

    // ---- Helpers workflow ----

    public function estModifiable(): bool
    {
        return $this->statut === 'en_attente';
    }

    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    public function estValidee(): bool
    {
        return $this->statut === 'validee';
    }

    public function estRejetee(): bool
    {
        return $this->statut === 'rejetee';
    }

    // Total dépenses (affichage uniquement, pas de calcul de bénéfice)
    public function totalDepenses(): float
    {
        return (float) $this->depenses()->sum('montant');
    }
}
