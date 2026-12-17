<?php

/*
 * NOTE: Tabellen brand_partner.
 * Denne migration er genereret med en terminal-kommando, som jeg har fået af Claude
 * (jeg brugte Claude til at give mig terminal-kommandoerne til at oprette filerne).
 * Kommandoen i terminalen:
 *
 *     php artisan make:migration create_brand_partner_table
 */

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
        Schema::create('brand_partner', function (Blueprint $table) {
            $table->foreignId('partner_id')->constrained();
            $table->foreignId('brand_id')->constrained();
            $table->primary(['partner_id', 'brand_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_partner');
    }
};
