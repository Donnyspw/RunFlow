<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_kategori_lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->cascadeOnDelete();
            $table->string('nama_kategori');
            $table->unsignedInteger('kuota')->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['id_event', 'nama_kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_kategori_lomba');
    }
};
