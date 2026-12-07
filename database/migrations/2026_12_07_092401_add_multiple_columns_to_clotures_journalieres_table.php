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
        Schema::table('clotures_journalieres', function (Blueprint $table) {
            $table->decimal('total_ventes', 12, 2)->default(0)->after('montant_caisse');
            $table->decimal('montant_compte', 12, 2)->nullable()->after('total_ventes');
            $table->decimal('ecart', 12, 2)->default(0)->after('montant_compte');
            $table->unsignedInteger('nb_ventes')->default(0)->after('ecart');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clotures_journalieres', function (Blueprint $table) {
            $table->dropColumn(['total_ventes', 'montant_compte', 'ecart', 'nb_ventes']);
        });
    }
};
