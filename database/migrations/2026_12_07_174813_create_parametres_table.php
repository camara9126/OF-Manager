<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->string('valeur');
            $table->string('description')->nullable();
            $table->timestamps();
        });

         // Valeur par défaut : TVA 18%
        DB::table('parametres')->insert([
            'cle' => 'taux_tva_vente',
            'valeur' => '18',
            'description' => 'Taux de TVA appliqué aux ventes (%)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
