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
        Schema::create('price_tickets', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->enum('type_user', ['resident_adulte', 'resident_enfant', 'non_resident_adulte', 'non_resident_enfant']);
            $table->integer('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_tickets');
    }
};
