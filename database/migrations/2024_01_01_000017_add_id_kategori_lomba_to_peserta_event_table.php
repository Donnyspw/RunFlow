<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_event', function (Blueprint $table) {
            $table->foreignId('id_kategori_lomba')
                ->nullable()
                ->after('id_event')
                ->constrained('event_kategori_lomba')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('peserta_event', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_lomba']);
            $table->dropColumn('id_kategori_lomba');
        });
    }
};
