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
        Schema::table('commande_tickets', function (Blueprint $table) {
            $table->integer('number_resident_adulte')->nullable()->after('prixTotal');
            $table->integer('number_resident_enfant')->nullable()->after('number_resident_adulte');
            $table->integer('number_non_resident_adulte')->nullable()->after('number_resident_enfant');
            $table->integer('number_non_resident_enfant')->nullable()->after('number_non_resident_adulte');

            $table->date('dateEntree')->nullable()->after('number_non_resident_enfant');
            $table->date('dateExpiration')->nullable()->after('dateEntree');
            $table->string('vehicule')->nullable()->change();
            $table->string('vehiculeCount')->nullable()->change();
            $table->string('hebergement')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commande_tickets', function (Blueprint $table) {
            $table->dropColumn([
                'number_resident_adulte',
                'number_resident_enfant',
                'number_non_resident_adulte',
                'number_non_resident_enfant',
                'dateEntree',
                'dateExpiration',
            ]);
        });
    }
};
