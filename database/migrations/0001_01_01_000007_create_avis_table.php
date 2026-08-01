<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_echange_id')->constrained('demandes_echange')->cascadeOnDelete();
            $table->foreignId('auteur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('cible_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->unsignedTinyInteger('note'); // 1 à 5
            $table->string('commentaire', 1000)->nullable();
            $table->boolean('est_signale')->default(false);
            $table->timestamps();

            $table->unique(['demande_echange_id', 'auteur_id'], 'avis_unique_par_echange');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
