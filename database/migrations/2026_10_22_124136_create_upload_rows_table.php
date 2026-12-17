<?php

/*
 * NOTE: Tabellen upload_rows.
 * Denne migration er genereret med en terminal-kommando, som jeg har fået af Claude
 * (jeg brugte Claude til at give mig terminal-kommandoerne til at oprette filerne).
 * Kommandoen i terminalen:
 *
 *     php artisan make:migration create_upload_rows_table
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
        Schema::create('upload_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained();
            $table->unsignedInteger('row_number');
            $table->json('data');
            $table->json('errors')->nullable();
            $table->json('warnings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upload_rows');
    }
};
