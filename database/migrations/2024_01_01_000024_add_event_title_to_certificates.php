<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('event_title')->nullable()->after('event_id');
            $table->date('event_date')->nullable()->after('event_title');
        });

        // Backfill existing certificates
        DB::statement('UPDATE certificates c JOIN events e ON c.event_id = e.id SET c.event_title = e.title, c.event_date = DATE(e.starts_at)');
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['event_title', 'event_date']);
        });
    }
};
