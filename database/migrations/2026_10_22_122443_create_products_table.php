<?php

/*
 * NOTE: Tabellen products.
 * Denne migration er genereret med en terminal-kommando, som jeg har fået af Claude
 * (jeg brugte Claude til at give mig terminal-kommandoerne til at oprette filerne).
 * Kommandoen i terminalen:
 *
 *     php artisan make:migration create_products_table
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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained();
            $table->foreignId('brand_id')->constrained();
            $table->string('sku');
            $table->string('name');
            $table->string('ean')->unique();
            $table->decimal('recommended_price', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
