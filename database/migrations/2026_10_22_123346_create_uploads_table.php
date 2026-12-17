<?php

/*
 * NOTE: Tabellen uploads.
 * Denne migration er genereret med en terminal-kommando, som jeg har fået af Claude
 * (jeg brugte Claude til at give mig terminal-kommandoerne til at oprette filerne).
 * Kommandoen i terminalen:
 *
 *     php artisan make:migration create_uploads_table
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
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->string('filename');
            $table->string('status');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};
