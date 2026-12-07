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
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chariot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // gérant
            $table->date('date_vente');
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('statut', ['active', 'annulee', 'cloturee'])->default('active');
            $table->timestamp('annulee_le')->nullable();
            $table->text('motif_annulation')->nullable();
            $table->timestamps();

            $table->index(['chariot_id', 'date_vente', 'statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
