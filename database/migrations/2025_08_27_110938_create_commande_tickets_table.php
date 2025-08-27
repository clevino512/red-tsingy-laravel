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

            $table->string('numero_commande')->unique();
            $table->string('type_person');
            $table->integer('number_adulte');
            $table->integer('number_enfant');
            $table->integer('number_person');
            $table->integer('total_price_adulte');
            $table->integer('total_price_enfant');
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
