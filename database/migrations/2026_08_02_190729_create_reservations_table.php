<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('trajet_id')
                ->constrained()
                ->onDelete('cascade');


            $table->integer('nombre_places');

            $table->text('places');

            $table->string('telephone');

            $table->boolean('assurance')
                ->default(false);

            $table->boolean('bagage')
                ->default(false);

            $table->decimal('montant_total', 10, 2)
                ->nullable();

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
