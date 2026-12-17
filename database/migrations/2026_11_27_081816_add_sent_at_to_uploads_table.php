<?php

/*
 * NOTE: Tabellen uploads (tilføjer sent_at).
 * Denne migration er genereret med en terminal-kommando, som jeg har fået af Claude
 * (jeg brugte Claude til at give mig terminal-kommandoerne til at oprette filerne).
 * Kommandoen i terminalen:
 *
 *     php artisan make:migration add_sent_at_to_uploads_table --table=uploads
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            $table->timestamp('sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            $table->dropColumn('sent_at');
        });
    }
};