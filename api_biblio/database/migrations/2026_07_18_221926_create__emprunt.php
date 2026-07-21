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
        Schema::create('_emprunts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ouvrage_id')->constrained('_ouvrages');
    $table->foreignId('lecteur_id')->constrained();
    $table->foreignId('utilisateur_id')->constrained('users');
    $table->date('date_emprunt');
    $table->date('date_retour_prevue');
    $table->date('date_retour_effectif')->nullable();
    $table->boolean('prolongation')->default(false);
    $table->date('date_prolongation')->nullable();
    $table->enum('statut', ['en_cours', 'rendu', 'retard'])->default('en_cours');
    $table->boolean('derogation_accordee')->default(false);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_emprunt');
    }
};
