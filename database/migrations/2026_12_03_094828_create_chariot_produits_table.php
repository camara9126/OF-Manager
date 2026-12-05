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
        Schema::create('chariot_produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chariot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->decimal('prix_override', 10, 2)->nullable(); // null = prix global
            $table->boolean('disponible')->default(true);
            $table->timestamps();
            
            $table->unique(['chariot_id', 'produit_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chariot_produits');
    }
};
