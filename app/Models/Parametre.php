<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $fillable = ['cle', 'valeur', 'description'];

    public static function get(string $cle, $default = null)
    {
        return static::where('cle', $cle)->value('valeur') ?? $default;
    }

    public static function set(string $cle, $valeur): void
    {
        static::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
    }

    public static function tauxTvaVente(): float
    {
        return (float) static::get('taux_tva_vente', 18);
    }
}
