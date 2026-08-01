<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table `sessions` conservée en anglais : imposée par le framework Laravel
     * (pilote de session « database »), aucun nom personnalisable.
     */
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('email')->unique();
            $table->string('mot_de_passe');
            $table->string('bio', 1000)->nullable();
            $table->string('localisation', 120)->nullable();
            $table->string('avatar')->nullable();
            $table->enum('role', ['membre', 'administrateur'])->default('membre');
            $table->boolean('est_suspendu')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('jetons_reinitialisation', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('jetons_reinitialisation');
        Schema::dropIfExists('utilisateurs');
    }
};
