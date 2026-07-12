<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('events', 'status_event')) {
            DB::table('events')->where('status_event', 'Done')->update(['status_event' => 'Completed']);
            DB::table('events')->where('status_event', 'Cancelled')->update(['status_event' => 'Rejected']);
        }

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE events MODIFY status_event ENUM('Pending', 'In Progress', 'Completed', 'Rejected') NOT NULL DEFAULT 'Pending'");
        }

        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'alasan_penolakan')) {
                $table->text('alasan_penolakan')->nullable()->after('status_event');
            }
            if (! Schema::hasColumn('events', 'ditinjau_pada')) {
                $table->timestamp('ditinjau_pada')->nullable()->after('alasan_penolakan');
            }
            if (! Schema::hasColumn('events', 'ditinjau_oleh')) {
                $table->foreignId('ditinjau_oleh')->nullable()->after('ditinjau_pada')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'ditinjau_oleh')) {
                $table->dropConstrainedForeignId('ditinjau_oleh');
            }
            if (Schema::hasColumn('events', 'ditinjau_pada')) {
                $table->dropColumn('ditinjau_pada');
            }
            if (Schema::hasColumn('events', 'alasan_penolakan')) {
                $table->dropColumn('alasan_penolakan');
            }
        });

        DB::table('events')->where('status_event', 'Completed')->update(['status_event' => 'Done']);
        DB::table('events')->where('status_event', 'Rejected')->update(['status_event' => 'Cancelled']);

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE events MODIFY status_event ENUM('Pending', 'In Progress', 'Done', 'Cancelled') NOT NULL DEFAULT 'Pending'");
        }
    }
};
