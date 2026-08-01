<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('contenu', 500);
            $table->string('lien')->nullable();
            $table->boolean('est_lue')->default(false);
            $table->timestamps();

            $table->index(['utilisateur_id', 'est_lue']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
