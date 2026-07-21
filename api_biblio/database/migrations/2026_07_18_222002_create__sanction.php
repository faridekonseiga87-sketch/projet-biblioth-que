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
        Schema::create('_sanction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emprunt_id')->constrained('_emprunt')->onDelete('cascade');
            $table->text('motif');
            $table->date('date_debut');
            $table->date('date_fin_prevue');
            $table->enum('statut_sanction', ['en_cours', 'levee'])->default('en_cours');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_sanction');
    }
};