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
        Schema::create('lecteurs', function (Blueprint $table) {
    $table->id();
    $table->string('cnib');
    $table->string('nom');
    $table->string('prenom');
    $table->string('email')->unique();
    $table->string('structure');
    $table->string('fonction');
    $table->string('matricule');
    $table->string('telephone');
    $table->enum('status', ['actif', 'suspendu']);
    $table->integer('quota_emprunts')->default(2);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_lecteur');
    }
};
