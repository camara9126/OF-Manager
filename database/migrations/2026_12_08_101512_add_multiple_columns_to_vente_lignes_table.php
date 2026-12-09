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
        Schema::table('vente_lignes', function (Blueprint $table) {
            $table->decimal('taux_tva', 5, 2)->default(0)->after('sous_total'); // 0 = pas de TVA
            $table->decimal('montant_tva', 12, 2)->default(0)->after('taux_tva');
            $table->decimal('montant_ht', 12, 2)->nullable()->after('montant_tva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vente_lignes', function (Blueprint $table) {
            $table->dropColumn(['sous_total', 'taux_tva', 'montant_tva', 'montant_ht']);
        });
    }
};
