<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chariot extends Model
{
    protected $table = 'chariots';

    protected $fillable = [
        'nom',
        'localisation',
        'actif',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    // ---- Relations ----

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function gerants(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(Produit::class, 'chariot_produits')
                    ->withPivot('prix_override', 'disponible')
                    ->withTimestamps();
    }

    public function clotures(): HasMany
    {
        return $this->hasMany(Clotures_Journalieres::class);
    }

    // ---- Helpers ----

    public function aCloturePour(string $date): bool
    {
        return $this->clotures()->where('date_cloture', $date)->exists();
    }
}
