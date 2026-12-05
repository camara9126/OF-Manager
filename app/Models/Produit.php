<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'actif' => 'boolean',
        ];
    }

    public function chariots(): BelongsToMany
    {
        return $this->belongsToMany(Chariot::class, 'chariot_produits')
                    ->withPivot('prix_override', 'disponible')
                    ->withTimestamps();
    }

    // Prix effectif pour un chariot donné
    public function prixPourChariot(Chariot $chariot): float
    {
        $pivot = $this->chariots()->where('chariot_id', $chariot->id)->first()?->pivot;

        if ($pivot && $pivot->prix_override !== null) {
            return (float) $pivot->prix_override;
        }

        return (float) $this->prix;
    }
}
