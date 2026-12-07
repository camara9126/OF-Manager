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
        Schema::create('achats', function (Blueprint $table) {
            $table->id();
             $table->date('date_achat');
            $table->string('fournisseur')->nullable(); // texte libre
            $table->string('libelle');                 // ex: "Stock burgers"
            $table->string('categorie')->nullable();   // ex: "Marchandise", "Fourniture"
            $table->decimal('montant_ht', 12, 2);
            $table->decimal('taux_tva', 5, 2)->default(18.00); // en %
            $table->decimal('montant_tva', 12, 2);
            $table->decimal('montant_ttc', 12, 2);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('date_achat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achats');
    }
};
