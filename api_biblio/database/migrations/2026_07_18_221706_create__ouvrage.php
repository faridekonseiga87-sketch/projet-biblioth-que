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
        Schema::create('_ouvrages', function (Blueprint $table) {
            $table->id();
            $table->string('isbn')->unique();
            $table->string('titre');
            $table->string('code');
            $table->integer('quantite');
            $table->string('status')->default('disponible');
            $table->string('cote');
            $table->enum('type_document', ['livre', 'memoire', 'article', 'autre']);
            $table->enum('confidentialite', ['public', 'interne', 'confidentiel']);
            $table->foreignId('categorie_id')->constrained('_categories')->onDelete('cascade');
            $table->foreignId('auteur_id')->constrained('_auteurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_ouvrages');
    }
};