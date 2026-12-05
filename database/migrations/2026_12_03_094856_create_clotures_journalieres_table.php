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
        Schema::create('clotures_journalieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chariot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(); // gérant déclarant
            $table->date('date_cloture'); // permet de déclarer un jour passé
            $table->decimal('montant_caisse', 12, 2);
            $table->text('commentaire')->nullable();
            $table->enum('statut', ['en_attente', 'validee', 'rejetee'])->default('en_attente');
            $table->foreignId('valide_par')->nullable()->constrained('users'); // admin
            $table->timestamp('valide_le')->nullable();
            $table->text('motif_rejet')->nullable();
            $table->timestamps();
            
            // Un chariot = une clôture par date
            $table->unique(['chariot_id', 'date_cloture']);
            $table->index(['statut', 'date_cloture']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clotures_journalieres');
    }
};
