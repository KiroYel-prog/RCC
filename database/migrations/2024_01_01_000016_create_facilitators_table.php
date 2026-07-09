<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('facilitators', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('esign')->nullable(); // path to uploaded e-signature
            $table->timestamps();
        });

        // Add facilitator_id to events
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('facilitator_id')->nullable()->after('is_active')
                  ->constrained('facilitators')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['facilitator_id']);
            $table->dropColumn('facilitator_id');
        });
        Schema::dropIfExists('facilitators');
    }
};
