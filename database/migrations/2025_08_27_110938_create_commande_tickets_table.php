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
        Schema::create('commande_tickets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            
            $table->foreignId('mode_entree_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('hebergement_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('numero_commande')->unique();
            
            $table->integer('number_person');

            $table->integer('number_adulte');
            $table->integer('total_price_adulte');

            $table->integer('number_enfant');
            $table->integer('total_price_enfant');

            $table->integer('number_residant_adulte');
            $table->integer('total_price_residant_adulte');

            $table->integer('number_residant_enfant');
            $table->integer('total_price_residant_enfant');

            $table->integer('number_non_residant_adulte');
            $table->integer('total_price_non_residant_adulte');

            $table->integer('number_non_residant_enfant');
            $table->integer('total_price_non_residant_enfant');

            $table->integer('number_parking');
            $table->integer('total_price_parking');

            $table->integer('number_sejour');

            $table->integer('number_chambre_familiale');
            $table->integer('total_price_chambre_familiale');

            $table->integer('number_chambre_simple');
            $table->integer('total_price_chambre_simple');

            $table->integer('number_chambre_couple');
            $table->integer('total_price_chambre_couple');

            $table->integer('number_etoile_tante');
            $table->integer('total_price_etoile_tante');

            $table->integer('total_price_hebergement');

            $table->integer('total_price');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commande_tickets');
    }
};
