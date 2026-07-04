<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_progress', function (Blueprint $table) {
            $table->unsignedInteger('urutan')->default(0)->after('catatan');
        });

        DB::table('event_progress')
            ->orderBy('id_event')
            ->orderBy('id')
            ->get()
            ->groupBy('id_event')
            ->each(function ($items) {
                foreach ($items->values() as $index => $item) {
                    DB::table('event_progress')
                        ->where('id', $item->id)
                        ->update(['urutan' => $index + 1]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('event_progress', function (Blueprint $table) {
            $table->dropColumn('urutan');
        });
    }
};
