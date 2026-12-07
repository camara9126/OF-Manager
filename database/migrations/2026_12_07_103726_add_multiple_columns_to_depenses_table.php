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
        Schema::table('depenses', function (Blueprint $table) {
            $table->foreignId('cloture_id')->nullable()->change();
            $table->string('categorie')->nullable()->after('libelle');
            $table->decimal('taux_tva', 5, 2)->default(0)->after('montant'); // 0 = pas de TVA
            $table->decimal('montant_tva', 12, 2)->default(0)->after('taux_tva');
            $table->decimal('montant_ttc', 12, 2)->nullable()->after('montant_tva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->dropColumn(['categorie', 'taux_tva', 'montant_tva', 'montant_ttc']);
        });
    }
};
