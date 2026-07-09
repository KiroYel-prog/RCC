<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('facilitator_name')->nullable()->after('certificate_template');
            $table->string('facilitator_esign')->nullable()->after('facilitator_name');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['facilitator_name', 'facilitator_esign']);
        });
    }
};
