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

            $table->string('numero_commande')->unique();

            $table->string('vehicule')->nullable();
            $table->integer('vehiculeCount')->nullable();
            $table->string('hebergement')->nullable();
            $table->integer('prixTotal');
            
            $table->date('dateEntree');
            $table->date('dateExpiration');

            $table->integer('number_resident_adulte')->nullable();
            $table->integer('number_resident_enfant')->nullable();
            $table->integer('number_non_resident_adulte')->nullable();
            $table->integer('number_non_resident_enfant')->nullable();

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
