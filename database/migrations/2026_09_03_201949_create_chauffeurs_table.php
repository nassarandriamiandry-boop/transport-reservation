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
    Schema::create('chauffeurs', function (Blueprint $table) {

        $table->id();

        $table->string('nom');

        $table->string('prenom')->nullable();

        $table->string('telephone')->unique();

        $table->string('email')->nullable()->unique();

        $table->string('numero_permis')->unique();

        $table->date('date_naissance')->nullable();

        $table->string('adresse')->nullable();

        $table->string('photo')->nullable();

        $table->enum('statut', [
            'disponible',
            'en_course',
            'indisponible'
        ])->default('disponible');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chauffeurs');
    }
};
