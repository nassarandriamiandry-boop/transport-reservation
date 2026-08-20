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
        Schema::create('reservations', function (Blueprint $table) {

            $table->id();

            // Relations
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('trajet_id')
                ->constrained()
                ->onDelete('cascade');


            // Réservation
            $table->integer('nombre_places');

            // Plusieurs sièges (A1,A2,B1...)
            $table->text('places');


            // Informations complémentaires
            $table->string('telephone');

            $table->boolean('assurance')
                ->default(false);

            $table->boolean('bagage')
                ->default(false);


            // Prix total
            $table->decimal('montant_total', 10, 2)
                ->nullable();


            // Statut
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled'
            ])->default('pending');


            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
