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
        Schema::create('notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lecteur_id')->constrained();
    $table->string('titre');
    $table->text('message');
    $table->enum('type', ['email', 'systeme']);
    $table->boolean('lu')->default(false);
    $table->timestamp('date_envoi');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_notification');
    }
};
