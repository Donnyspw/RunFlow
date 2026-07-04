<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->cascadeOnDelete();
            $table->string('nama_tahapan');
            $table->enum('status_tahapan', ['Pending', 'On Progress', 'Done'])->default('Pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_progress');
    }
};
