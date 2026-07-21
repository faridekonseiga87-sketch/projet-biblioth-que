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
        Schema::create('historique_actions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('utilisateur_id')->constrained('users');
    $table->string('action');
    $table->string('table_concernee');
    $table->integer('id_enregistrement');
    $table->json('details');
    $table->timestamp('date_action');
    $table->string('adresse_ip');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_historique');
    }
};
