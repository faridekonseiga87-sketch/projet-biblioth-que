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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // Nouveau champ
            $table->string('prenom'); // Nouveau champ
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('telephone'); // Nouveau champ
            $table->enum('role', ['admin', 'agent', 'chef_de_service','directeur']); // Nouveau champ
            $table->string('status')->default('actif'); // Nouveau champ
            $table->rememberToken();
            $table->timestamps();
        });

        // ... gardez vos tables password_reset_tokens et sessions intactes
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};