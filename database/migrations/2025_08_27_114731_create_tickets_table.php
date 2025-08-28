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
        Schema::create('tickets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            
            $table->id();
            $table->foreignId('commande_ticket_id')
                  ->constrained()
                  ->onDelete('cascade');
        
            $table->foreignId('price_ticket_id')
                  ->constrained()
                  ->onDelete('cascade');
        
            $table->uuid('code')->unique();
            $table->string('qr_path')->nullable();
        
            $table->string('type_user');
            $table->enum('statut', ['Accès', 'Non accès'])->default('Non accès');
            $table->dateTime('date_start');
            $table->dateTime('date_end');
            $table->timestamps();
        
            $table->index('commande_ticket_id');
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
