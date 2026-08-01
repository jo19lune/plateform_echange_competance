<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_echange', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emetteur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('recepteur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('competence_id')->constrained('competences')->cascadeOnDelete();
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee', 'terminee'])->default('en_attente');
            $table->string('message', 1000);
            $table->timestamps();

            $table->index(['recepteur_id', 'statut']);
            $table->index(['emetteur_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_echange');
    }
};
