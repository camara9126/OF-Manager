<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chariot_produit extends Model
{
    protected $table = 'chariot_produits';

    protected $fillable = [
        'chariot_id',
        'produit_id',
        'prix_override',
        'disponible',
    ];

    public function chariot()
    {
        return $this->belongsTo(Chariot::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
