<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eo_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->cascadeOnDelete();
            $table->foreignId('id_client')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique('id_event');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eo_reviews');
    }
};
