<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Store template as base64 in events table
        Schema::table('events', function (Blueprint $table) {
            $table->longText('certificate_template_data')->nullable()->after('certificate_template');
        });

        // Store esign as base64 in facilitators table
        Schema::table('facilitators', function (Blueprint $table) {
            $table->longText('esign_data')->nullable()->after('esign');
        });

        // Store certificates as base64 in certificates table
        Schema::table('certificates', function (Blueprint $table) {
            $table->longText('file_data')->nullable()->after('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('certificate_template_data');
        });
        Schema::table('facilitators', function (Blueprint $table) {
            $table->dropColumn('esign_data');
        });
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn('file_data');
        });
    }
};
