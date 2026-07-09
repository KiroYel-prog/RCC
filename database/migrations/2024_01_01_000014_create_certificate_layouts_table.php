<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificate_layouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->json('fields'); // stores all field positions & styles
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_layouts');
    }
};
