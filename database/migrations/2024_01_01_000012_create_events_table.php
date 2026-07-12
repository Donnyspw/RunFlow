<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_client')->constrained('users')->cascadeOnDelete();
            $table->string('nama_event');
            $table->string('kategori_event');
            $table->integer('target_peserta');
            $table->date('tanggal_event');
            $table->string('file_tor')->nullable();
            $table->enum('status_event', ['Pending', 'In Progress', 'Completed', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
