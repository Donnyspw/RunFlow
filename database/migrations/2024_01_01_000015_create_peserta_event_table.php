<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->cascadeOnDelete();
            $table->string('id_pendaftaran')->nullable();
            $table->string('nama_peserta');
            $table->enum('gender', ['L', 'P']);
            $table->integer('usia')->nullable();
            $table->string('kategori')->nullable();
            $table->string('ukuran_jersey')->nullable();
            $table->timestamp('waktu_daftar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_event');
    }
};
